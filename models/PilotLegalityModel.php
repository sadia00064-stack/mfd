<?php

/**
 * Pilot Legality Model - §135.267 Compliance
 * 
 * Handles pilot flight/duty time calculations and legality checks
 * per Part 135.267 regulations
 */
class PilotLegalityModel extends CI_Model {
    
    // Default limits per §135.267 (used if operator has no custom settings)
    const DEFAULT_SINGLE_PILOT_FLIGHT_LIMIT = 8 * 60;      // 8 hours in minutes
    const DEFAULT_TWO_PILOT_FLIGHT_LIMIT = 10 * 60;        // 10 hours in minutes
    const DEFAULT_DUTY_PERIOD_LIMIT = 14 * 60;             // 14 hours in minutes
    const DEFAULT_REQUIRED_REST = 16 * 60;                 // 16 hours consecutive rest
    const DEFAULT_WARN_THRESHOLD = 0.85;                   // 85% of limit (per spec)
    
    // Calendar-based limits per §135.267(b)
    const DEFAULT_CALENDAR_QUARTER_LIMIT = 500 * 60;       // 500 hours in minutes
    const DEFAULT_TWO_QUARTERS_LIMIT = 800 * 60;           // 800 hours in minutes
    const DEFAULT_CALENDAR_YEAR_LIMIT = 1400 * 60;         // 1,400 hours in minutes
    
    // Cache for operator limits (to avoid repeated DB queries)
    private $operatorLimitsCache = [];
    
    public function __construct() {
        parent::__construct();
        $this->load->model('DutyTimeModel');
    }
    
    /**
     * Get legality limits for a specific operator
     * Loads from database or uses defaults
     * 
     * @param int $operatorId - Operator ID (custid from clientinfo)
     * @return array - Array with limit values
     */
    private function getOperatorLimits($operatorId) {
        // Check cache first
        if (isset($this->operatorLimitsCache[$operatorId])) {
            return $this->operatorLimitsCache[$operatorId];
        }
        
        // Load from database
        $query = $this->db->select('legality_limits')
            ->from('clientinfo')
            ->where('custid', $operatorId)
            ->get();
        
        $limits = [
            'single_pilot_flight_24h' => self::DEFAULT_SINGLE_PILOT_FLIGHT_LIMIT,
            'two_pilot_flight_24h' => self::DEFAULT_TWO_PILOT_FLIGHT_LIMIT,
            'duty_period_max' => self::DEFAULT_DUTY_PERIOD_LIMIT,
            'required_rest_prior' => self::DEFAULT_REQUIRED_REST,
            'warn_threshold_percent' => self::DEFAULT_WARN_THRESHOLD * 100,
            'calendar_quarter_limit' => self::DEFAULT_CALENDAR_QUARTER_LIMIT,
            'two_quarters_limit' => self::DEFAULT_TWO_QUARTERS_LIMIT,
            'calendar_year_limit' => self::DEFAULT_CALENDAR_YEAR_LIMIT
        ];
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            if (!empty($row->legality_limits)) {
                $customLimits = json_decode($row->legality_limits, true);
                if (is_array($customLimits)) {
                    // Merge custom limits with defaults
                    $limits = array_merge($limits, $customLimits);
                }
            }
        }
        
        // Convert warn_threshold_percent to decimal for internal use
        $limits['warn_threshold'] = $limits['warn_threshold_percent'] / 100;
        
        // Cache the result
        $this->operatorLimitsCache[$operatorId] = $limits;
        
        return $limits;
    }
    
    /**
     * Get operator ID for a given pilot
     * 
     * @param int $pilotId - Pilot ID
     * @return int - Operator ID (custid)
     */
    private function getOperatorIdForPilot($pilotId) {
        $query = $this->db->select('custid')
            ->from('pilot_info')
            ->where('pilotid', $pilotId)
            ->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->custid;
        }
        
        return 0;
    }
    
    /**
     * Check pilot legality for a proposed duty period
     * 
     * @param int $pilotId - Pilot ID
     * @param string $proposedDutyStart - Proposed duty start time (UTC datetime)
     * @param string $proposedDutyEnd - Proposed duty end time (UTC datetime)
     * @param int $crewMode - 1 = single pilot, 2 = two pilots
     * @param float $expectedFlightMinutes - Expected flight time in minutes (optional)
     * @return array - Validation result with status and details
     */
    public function checkPilotLegality($pilotId, $proposedDutyStart, $proposedDutyEnd, $crewMode = 1, $expectedFlightMinutes = 0) {

        // Load operator-specific limits
        $operatorId = $this->getOperatorIdForPilot($pilotId);
        $limits = $this->getOperatorLimits($operatorId);
        
        // Get flight time limit based on crew mode
        $flightLimit = ($crewMode == 2) ? $limits['two_pilot_flight_24h'] : $limits['single_pilot_flight_24h'];
        $dutyLimit = $limits['duty_period_max'];
        $restRequired = $limits['required_rest_prior'];
        $warnThreshold = $limits['warn_threshold'];

        // Anchor time for calculations (proposed duty end)
        $anchorTime = new DateTime($proposedDutyEnd, new DateTimeZone('UTC'));
        
        // Calculate 24-hour rolling flight time
        $flight24h = $this->calculate24HourFlightTime($pilotId, $anchorTime);
        
        // Calculate 24-hour rolling duty time (same window as flight_24h)
        $dutyMinutes = $this->calculate24HourDutyTime($pilotId, $anchorTime);
        
        // Duty window for rest/flight-in-duty checks
        $dutyStart = new DateTime($proposedDutyStart, new DateTimeZone('UTC'));
        $dutyEnd = new DateTime($proposedDutyEnd, new DateTimeZone('UTC'));

        // Calculate rest prior to duty (with overlap detection)
        $restResult = $this->calculateRestPrior($pilotId, $dutyStart, $dutyEnd);
        $restPrior = $restResult['rest_minutes'];
        $hasOverlap = $restResult['has_overlap'];
        
        // Calculate flight time within duty period
        $flightInDuty = $this->calculateFlightInDuty($pilotId, $dutyStart, $dutyEnd);
        if ($expectedFlightMinutes > 0) {
            $flightInDuty += $expectedFlightMinutes;
        }
        
        // Calculate calendar-based flight times (§135.267(b))
        $calendarQuarterFlight = $this->calculateCalendarQuarterFlightTime($pilotId, $anchorTime);
        $twoQuartersFlight = $this->calculateTwoQuartersFlightTime($pilotId, $anchorTime);
        $calendarYearFlight = $this->calculateCalendarYearFlightTime($pilotId, $anchorTime);
        
        // Perform checks in order (First Limiting Factor logic)
        $checks = [
            'flight_24h' => [
                'pass' => ($flight24h + $expectedFlightMinutes) <= $flightLimit,
                'current' => $flight24h + $expectedFlightMinutes,
                'limit' => $flightLimit,
                'title' => '24-hr flight limit (' . ($crewMode == 2 ? 'two pilots 10:00' : 'single-pilot 8:00') . ')',
                'order' => 1
            ],
            'duty_length' => [
                'pass' => $dutyMinutes <= $dutyLimit,
                'current' => $dutyMinutes,
                'limit' => $dutyLimit,
                'title' => 'Duty period limit (' . $this->formatMinutes($dutyLimit) . ')',
                'order' => 2
            ],
            'flight_in_duty' => [
                'pass' => $flightInDuty <= $flightLimit,
                'current' => $flightInDuty,
                'limit' => $flightLimit,
                'title' => 'Flight within duty (' . ($crewMode == 2 ? 'two pilots 10:00' : 'single-pilot 8:00') . ')',
                'order' => 3
            ],
            'rest_prior' => [
                'pass' => $restPrior >= $restRequired && !$hasOverlap,
                'current' => $restPrior,
                'limit' => $restRequired,
                'title' => 'Rest prior (' . $this->formatMinutes($restRequired) . ' consecutive)',
                'order' => 4,
                'has_overlap' => $hasOverlap,
                'overlap_duty' => $hasOverlap ? $restResult['overlap_duty'] : null
            ],
            'calendar_quarter' => [
                'pass' => ($calendarQuarterFlight + $expectedFlightMinutes) <= $limits['calendar_quarter_limit'],
                'current' => $calendarQuarterFlight + $expectedFlightMinutes,
                'limit' => $limits['calendar_quarter_limit'],
                'title' => 'Calendar quarter (500:00)',
                'order' => 5
            ],
            'two_quarters' => [
                'pass' => ($twoQuartersFlight + $expectedFlightMinutes) <= $limits['two_quarters_limit'],
                'current' => $twoQuartersFlight + $expectedFlightMinutes,
                'limit' => $limits['two_quarters_limit'],
                'title' => 'Two consecutive quarters (800:00)',
                'order' => 6
            ],
            'calendar_year' => [
                'pass' => ($calendarYearFlight + $expectedFlightMinutes) <= $limits['calendar_year_limit'],
                'current' => $calendarYearFlight + $expectedFlightMinutes,
                'limit' => $limits['calendar_year_limit'],
                'title' => 'Calendar year (1,400:00)',
                'order' => 7
            ]
        ];
        
        // Determine first limiting factor
        $firstLimitingFactor = null;
        $isLegal = true;
        $violations = [];
        
        foreach ($checks as $key => $check) {
            if (!$check['pass']) {
                $isLegal = false;
                $violations[] = $key;
                if ($firstLimitingFactor === null) {
                    $firstLimitingFactor = $key;
                }
            }
        }
        
        // Calculate earliest legal time if not legal
        $earliestLegalTime = null;
        if (!$isLegal && $firstLimitingFactor) {
            $earliestLegalTime = $this->calculateEarliestLegalTime($pilotId, $firstLimitingFactor, $crewMode, $limits);
        }
        
        // Determine status (LEGAL, WARN, NOT_LEGAL)
        $status = 'LEGAL';
        if (!$isLegal) {
            $status = 'NOT_LEGAL';
        } else {
            // Check for warnings (>=threshold% of limit)
            // Note: rest_prior is a MINIMUM requirement, so WARN doesn't apply (more rest is better)
            foreach ($checks as $key => $check) {
                if ($key !== 'rest_prior' && $check['pass'] && $check['current'] >= ($check['limit'] * $warnThreshold)) {
                    $status = 'WARN';
                    break;
                }
            }
        }
        
        return [
            'is_legal' => $isLegal,
            'status' => $status,
            'violations' => $violations,
            'first_limiting_factor' => $firstLimitingFactor,
            'earliest_legal_time' => $earliestLegalTime,
            'checks' => $checks
        ];
    }
    
    /**
     * Calculate 24-hour rolling flight time (Part 135 only)
     * 
     * @param int $pilotId
     * @param DateTime $anchorTime - Point in time to calculate from
     * @return int - Flight time in minutes
     */
    private function calculate24HourFlightTime($pilotId, $anchorTime) {
        $start24h = clone $anchorTime;
        $start24h->modify('-24 hours');
        
        $query = $this->db->select('SUM(calculated_time) as total')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('legtype', '2') // Part 135 only
            ->where('isschedule', 0) // Only actual flights
            ->where('leg_out_time >=', $start24h->format('Y-m-d H:i:s'))
            ->where('leg_out_time <', $anchorTime->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate 24-hour rolling duty time
     * 
     * @param int $pilotId
     * @param DateTime $anchorTime - Point in time to calculate from
     * @return int - Duty time in minutes
     */
    private function calculate24HourDutyTime($pilotId, $anchorTime) {
        $start24h = clone $anchorTime;
        $start24h->modify('-24 hours');
        
        $query = $this->db->select('SUM(duty_time) as total')
            ->from('pilot_duty_times')
            ->where('pilotid', $pilotId)
            ->where('start_time >=', $start24h->format('Y-m-d H:i:s'))
            ->where('start_time <', $anchorTime->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate flight time in current calendar quarter
     * Calendar quarters: Q1 (Jan-Mar), Q2 (Apr-Jun), Q3 (Jul-Sep), Q4 (Oct-Dec)
     * Regulation: "500 hours in any calendar quarter"
     * 
     * @param int $pilotId
     * @param DateTime $anchorTime - Point in time to calculate from (proposed duty end)
     * @return int - Flight time in minutes from quarter start to anchor time
     */
    private function calculateCalendarQuarterFlightTime($pilotId, $anchorTime) {
        $year = (int)$anchorTime->format('Y');
        $month = (int)$anchorTime->format('n');
        
        // Calculate quarter (1-4)
        $quarter = (int)ceil($month / 3);
        
        // Quarter start month (1, 4, 7, 10)
        $startMonth = ($quarter - 1) * 3 + 1;
        
        // Start of current quarter
        $quarterStart = new DateTime($year . '-' . str_pad($startMonth, 2, '0', STR_PAD_LEFT) . '-01 00:00:00', new DateTimeZone('UTC'));
        
        $query = $this->db->select('SUM(calculated_time) as total')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('legtype', '2') // Part 135 only
            ->where('isschedule', 0)
            ->where('leg_out_time >=', $quarterStart->format('Y-m-d H:i:s'))
            ->where('leg_out_time <=', $anchorTime->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate flight time in two consecutive calendar quarters
     * Regulation: "800 hours in any two consecutive calendar quarters"
     * Counts from start of previous quarter to anchor time (covers current + previous quarter)
     * 
     * @param int $pilotId
     * @param DateTime $anchorTime - Point in time to calculate from (proposed duty end)
     * @return int - Flight time in minutes from previous quarter start to anchor time
     */
    private function calculateTwoQuartersFlightTime($pilotId, $anchorTime) {
        $year = (int)$anchorTime->format('Y');
        $month = (int)$anchorTime->format('n');
        
        // Calculate current quarter (1-4)
        $currentQuarter = (int)ceil($month / 3);
        
        // Calculate previous quarter
        $prevQuarter = $currentQuarter - 1;
        $prevYear = $year;
        if ($prevQuarter < 1) {
            $prevQuarter = 4;
            $prevYear--;
        }
        
        // Start of previous quarter (to cover 2 consecutive quarters)
        $startMonth = ($prevQuarter - 1) * 3 + 1;
        
        $twoQuartersStart = new DateTime($prevYear . '-' . str_pad($startMonth, 2, '0', STR_PAD_LEFT) . '-01 00:00:00', new DateTimeZone('UTC'));
        
        $query = $this->db->select('SUM(calculated_time) as total')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('legtype', '2') // Part 135 only
            ->where('isschedule', 0)
            ->where('leg_out_time >=', $twoQuartersStart->format('Y-m-d H:i:s'))
            ->where('leg_out_time <=', $anchorTime->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate flight time in current calendar year
     * Calendar year: January 1 - December 31
     * Regulation: "1,400 hours in any calendar year"
     * 
     * @param int $pilotId
     * @param DateTime $anchorTime - Point in time to calculate from (proposed duty end)
     * @return int - Flight time in minutes from January 1 to anchor time
     */
    private function calculateCalendarYearFlightTime($pilotId, $anchorTime) {
        $year = (int)$anchorTime->format('Y');
        
        // Start of current year
        $yearStart = new DateTime($year . '-01-01 00:00:00', new DateTimeZone('UTC'));
        
        $query = $this->db->select('SUM(calculated_time) as total')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('legtype', '2') // Part 135 only
            ->where('isschedule', 0)
            ->where('leg_out_time >=', $yearStart->format('Y-m-d H:i:s'))
            ->where('leg_out_time <=', $anchorTime->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate rest prior to duty
     * 
     * @param int $pilotId
     * @param DateTime $dutyStart
     * @param DateTime $dutyEnd (optional) - if provided, checks for duty overlap
     * @return array - ['rest_minutes' => int, 'has_overlap' => bool, 'overlap_duty' => array|null]
     */
    private function calculateRestPrior($pilotId, $dutyStart, $dutyEnd = null) {
        // 1. Check for overlapping duties (schedule conflict)
        if ($dutyEnd !== null) {
            $overlapQuery = $this->db->select('id, start_time, end_time')
                ->from('pilot_duty_times')
                ->where('pilotid', $pilotId)
                ->group_start()
                    ->where('start_time <', $dutyEnd->format('Y-m-d H:i:s'))
                    ->where('end_time >', $dutyStart->format('Y-m-d H:i:s'))
                ->group_end()
                ->order_by('start_time', 'ASC')
                ->limit(1)
                ->get();
            
            if ($overlapQuery->num_rows() > 0) {
                $overlap = $overlapQuery->row();
                return [
                    'rest_minutes' => 0,
                    'has_overlap' => true,
                    'overlap_duty' => [
                        'id' => $overlap->id,
                        'start' => $overlap->start_time,
                        'end' => $overlap->end_time
                    ]
                ];
            }
        }
        
        // 2. Get last duty that ended before or at proposed duty start
        $query = $this->db->select('end_time')
            ->from('pilot_duty_times')
            ->where('pilotid', $pilotId)
            ->where('end_time <=', $dutyStart->format('Y-m-d H:i:s'))
            ->order_by('end_time', 'DESC')
            ->limit(1)
            ->get();
        
        if ($query->num_rows() == 0) {
            // No previous duty found, assume sufficient rest
            return [
                'rest_minutes' => self::DEFAULT_REQUIRED_REST,
                'has_overlap' => false,
                'overlap_duty' => null
            ];
        }
        
        $lastDutyEnd = new DateTime($query->row()->end_time, new DateTimeZone('UTC'));
        $diff = $lastDutyEnd->diff($dutyStart);
        $restMinutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
        
        return [
            'rest_minutes' => $restMinutes,
            'has_overlap' => false,
            'overlap_duty' => null
        ];
    }
    
    /**
     * Calculate flight time within a duty period
     * 
     * @param int $pilotId
     * @param DateTime $dutyStart
     * @param DateTime $dutyEnd
     * @return int - Flight time in minutes
     */
    private function calculateFlightInDuty($pilotId, $dutyStart, $dutyEnd) {
        $query = $this->db->select('SUM(calculated_time) as total')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('legtype', '2') // Part 135 only
            ->where('isschedule', 0)
            ->where('leg_out_time >=', $dutyStart->format('Y-m-d H:i:s'))
            ->where('leg_out_time <', $dutyEnd->format('Y-m-d H:i:s'))
            ->get();
        
        $result = $query->row();
        return $result && $result->total ? (int)$result->total : 0;
    }
    
    /**
     * Calculate earliest legal time for pilot
     * 
     * @param int $pilotId
     * @param string $limitingFactor - Which rule is limiting
     * @param int $crewMode
     * @return string|null - Earliest legal datetime or null
     */
    private function calculateEarliestLegalTime($pilotId, $limitingFactor, $crewMode, $limits) {
        $now = new DateTime('now', new DateTimeZone('UTC'));
        
        switch ($limitingFactor) {
            case 'rest_prior':
                // Need required rest from last duty end
                $query = $this->db->select('end_time')
                    ->from('pilot_duty_times')
                    ->where('pilotid', $pilotId)
                    ->order_by('end_time', 'DESC')
                    ->limit(1)
                    ->get();
                
                if ($query->num_rows() > 0) {
                    $lastDutyEnd = new DateTime($query->row()->end_time, new DateTimeZone('UTC'));
                    $lastDutyEnd->modify('+' . $limits['required_rest_prior'] . ' minutes');
                    return $lastDutyEnd->format('Y-m-d H:i:s');
                }
                break;
                
            case 'flight_24h':
                // Need to wait until oldest flight in 24h window drops off
                $start24h = clone $now;
                $start24h->modify('-24 hours');
                
                $query = $this->db->select('leg_out_time')
                    ->from('pilot_legs')
                    ->where('pilotid', $pilotId)
                    ->where('legtype', '2')
                    ->where('leg_out_time >=', $start24h->format('Y-m-d H:i:s'))
                    ->order_by('leg_out_time', 'ASC')
                    ->limit(1)
                    ->get();
                
                if ($query->num_rows() > 0) {
                    $oldestFlight = new DateTime($query->row()->leg_out_time, new DateTimeZone('UTC'));
                    $oldestFlight->modify('+24 hours');
                    return $oldestFlight->format('Y-m-d H:i:s');
                }
                break;
        }
        
        return $now->format('Y-m-d H:i:s');
    }
    
    /**
     * Get pilot activity timeline for date range
     * 
     * @param int $pilotId
     * @param string $dateFrom
     * @param string $dateTo
     * @param int $crewMode
     * @return array - Timeline data structure
     */
    public function getPilotLegalityTimeline($pilotId, $dateFrom, $dateTo, $crewMode = 1) {
        $startDate = new DateTime($dateFrom, new DateTimeZone('UTC'));
        $endDate = new DateTime($dateTo, new DateTimeZone('UTC'));
        
        // Load operator-specific limits
        $operatorId = $this->getOperatorIdForPilot($pilotId);
        $limits = $this->getOperatorLimits($operatorId);
        
        // Get all pilot legs in date range
        $legs = $this->db->select('*')
            ->from('pilot_legs')
            ->where('pilotid', $pilotId)
            ->where('isschedule', 0)
            ->where('leg_out_time >=', $startDate->format('Y-m-d H:i:s'))
            ->where('leg_out_time <=', $endDate->format('Y-m-d H:i:s'))
            ->order_by('leg_out_time', 'ASC')
            ->get()
            ->result();
        
        // Get all duty periods in date range
        $duties = $this->db->select('*')
            ->from('pilot_duty_times')
            ->where('pilotid', $pilotId)
            ->where('start_time >=', $startDate->format('Y-m-d H:i:s'))
            ->where('start_time <=', $endDate->format('Y-m-d H:i:s'))
            ->order_by('start_time', 'ASC')
            ->get()
            ->result();
        
        // Build day-by-day structure
        $days = [];
        $currentDate = clone $startDate;
        $dayNum = 1;
        
        while ($currentDate <= $endDate) {
            $dayStart = clone $currentDate;
            $dayEnd = clone $currentDate;
            $dayEnd->modify('+1 day');
            
            $dayData = [
                'day' => $dayNum,
                'date' => $currentDate->format('Y-m-d'),
                'type' => 'rest', // default
                'dutyMin' => 0,
                'flightMin' => 0,
                'segments' => []
            ];
            
            // Find legs for this day
            foreach ($legs as $leg) {
                $legOut = new DateTime($leg->leg_out_time, new DateTimeZone('UTC'));
                if ($legOut >= $dayStart && $legOut < $dayEnd) {
                    $dayData['type'] = 'work';
                    $dayData['flightMin'] += $leg->calculated_time;
                    
                    $legIn = new DateTime($leg->leg_in_time, new DateTimeZone('UTC'));
                    $startHour = (float)$legOut->format('H') + ((float)$legOut->format('i') / 60);
                    $duration = $leg->calculated_time / 60; // Convert to hours
                    
                    $segmentType = 'p135';
                    if ($leg->legtype == '1') $segmentType = 'p91';
                    elseif ($leg->legtype == '32') $segmentType = 'admin';
                    
                    $dayData['segments'][] = [
                        'type' => $segmentType,
                        'start' => $startHour,
                        'duration' => $duration
                    ];
                }
            }
            
            // Find duty periods for this day
            foreach ($duties as $duty) {
                $dutyStart = new DateTime($duty->start_time, new DateTimeZone('UTC'));
                if ($dutyStart >= $dayStart && $dutyStart < $dayEnd) {
                    $dayData['dutyMin'] = $duty->duty_time;
                    
                    $dutyEnd = new DateTime($duty->end_time, new DateTimeZone('UTC'));
                    $startHour = (float)$dutyStart->format('H') + ((float)$dutyStart->format('i') / 60);
                    $duration = $duty->duty_time / 60;
                    
                    // Add duty band (background)
                    array_unshift($dayData['segments'], [
                        'type' => 'duty',
                        'start' => $startHour,
                        'duration' => $duration
                    ]);
                }
            }
            
            $days[] = $dayData;
            $currentDate->modify('+1 day');
            $dayNum++;
        }
        
        // Calculate summary stats
        $flightLimit = ($crewMode == 2) ? $limits['two_pilot_flight_24h'] : $limits['single_pilot_flight_24h'];
        $dutyLimit = $limits['duty_period_max'];
        $restRequired = $limits['required_rest_prior'];
        
        $flight24h = $this->calculate24HourFlightTime($pilotId, $endDate);
        $lastDuty = end($duties);
        $dutyUsed = $lastDuty ? $lastDuty->duty_time : 0;
        $restResult = $this->calculateRestPrior($pilotId, $endDate);
        $restPrior = $restResult['rest_minutes'];
        
        $summary = [
            'flight24' => $this->formatMinutes($flight24h) . ' / ' . $this->formatMinutes($flightLimit),
            'duty' => $this->formatMinutes($dutyUsed) . ' / ' . $this->formatMinutes($dutyLimit),
            'rest' => $this->formatMinutes($restPrior) . ' / ' . $this->formatMinutes($restRequired),
            'status' => 'LEGAL'
        ];
        
        return [
            'days' => $days,
            'summary' => $summary,
            'limits' => $limits  // Include limits for frontend use
        ];
    }
    
    /**
     * Format minutes to HH:MM
     */
    private function formatMinutes($minutes) {
        $h = floor($minutes / 60);
        $m = $minutes % 60;
        return sprintf('%02d:%02d', $h, $m);
    }
}






