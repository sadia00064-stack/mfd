<style> 

    .table tfoot th, .table thead th {
    font-size: 14px;
}
.full-width{
    width: 100% 
}

.text-danger{ color: red !important}

@media print {
 #dvReport {
  display: block !important;
 }
}
</style>

<!--- <link href="<?php echo base_url(); ?>assets/css/select2.min.css" type="text/css" rel="stylesheet" />
 <script src="<?php echo base_url(); ?>assets/js/select2.js" type="text/javascript"></script>--->
<script src="<?php echo base_url(); ?>assets/js/printThis.js" type="text/javascript"></script>


<div id="dvReport" style="display:none"></div>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header"><?php  ///echo render_breadcrumbs($breadcrumbs); ?> Reporting > eForms</div>
   
    <div class="element-box-tp">        
           
       
         <div class="section">
           
            <div class="sBody" style="padding: 15px 20px;">
                
                <div class="table-responsive" style="font-size:11px">
				
				        <div class="section">
            <h1>Common Reports</h1>
            <p>This table lists reports that may be required by FAA regulation, company policy, or operational circumstances. It includes instructions and references for pilot, maintenance, and administrative use.</p>
            
            <div class="alert alert-warning">
                <strong>Important Notice:</strong>
                <p>All personnel are required to complete and submit a report <strong>only when explicitly directed</strong> by:</p>
                <ul>
                    <li>Applicable <strong>FAA regulations</strong>,</li>
                    <li>The <strong>Company Manual</strong> (for example GOM, GMM),</li>
                    <li>An authorized <strong>management representative</strong> (DO, CP, DM).</li>
                </ul>
                <p>Submitting reports outside of these directives may result in unnecessary regulatory scrutiny or procedural conflicts. When in doubt, consult with the Director of Operations, Chief Pilot, or Maintenance Manager before submitting any formal report.</p>
            </div>
        </div>

        <div class="section">
            <h1>Pilots</h1>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col" style="width:200px;">REPORT</th>
                            <th scope="col" style="width:300px;">FORM NAME/NUMBER/LINK</th>
                            <th scope="col" style="width:400px;">DESCRIPTION, WHEN REQUIRED</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Declaring an Emergency / Exercising Emergency Authority</td>
                            <td>
                                Email/letter sample: <a target="_blank"  href="<?=site_url();?>/assets/Emergency_Authority_Report_Template_Part135.docx">Emergency Authority Report Part 135 </a><br>
                                
                            </td>
                            <td>
                                Exercise of emergency authority that results in a deviation from a regulation.<br>
                                Reference: <a target="_blank" href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-A/section-135.19">https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-A/section-135.19</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Bird or other wildlife strike</td>
                            <td>
                                <a target="_blank"  href="https://www.faa.gov/documentLibrary/media/Form/faa-form-5200-7-wildlife-strike-report-2024.pdf">https://www.faa.gov/documentLibrary/media/Form/faa-form-5200-7-wildlife-strike-report-2024.pdf</a>
                            </td>
                            <td>
                                Use to report a collision or near miss causing evasive actions, between an aircraft and wildlife, such as birds, bats, or other animals.
                            </td>
                        </tr>
                        <tr>
                            <td>Electromagnetic interference</td>
                            <td>
                                Service Difficulty Report: <a target="_blank"  href="https://sdrs.faa.gov/">https://sdrs.faa.gov/</a>
                            </td>
                            <td>
                                Use when any disruption or degradation of aircraft systems caused by external sources of electromagnetic radiation. Required when critical aircraft systems are affected, it causes concern, is recurring or persistent, or is unusual or unexpected
                            </td>
                        </tr>
                        <tr>
                            <td>Suspected interference from PED</td>
                            <td>
                                Aviation Safety Reporting System: <a target="_blank"  href="https://asrs.arc.nasa.gov/report/electronic.html">https://asrs.arc.nasa.gov/report/electronic.html</a>
                            </td>
                            <td>
                                Use when aircraft equipment malfunctions or behaves strangely, and there's reason to believe a passenger's Portable Electronic Device (PED) might be the cause.
                            </td>
                        </tr>
                        <tr>
                            <td>Lighting strikes</td>
                            <td>
                                Service Difficulty Report: <a target="_blank"  href="https://sdrs.faa.gov/">https://sdrs.faa.gov/</a>
                            </td>
                            <td>
                                Use when aircraft is struck by lightning during flight or while on the ground. Required when pilots observe a lightning strike, post-flight inspection reveals evidence of a lightning strike, or aircraft systems malfunction in a way that suggests a possible lightning strike
                            </td>
                        </tr>
                        <tr>
                            <td>Laser strike</td>
                            <td>
                                Laser Beam Exposure Questionnaire: <a target="_blank"  href="https://www.faa.gov/sites/faa.gov/files/aircraft/safety/report/laserinfo/FAA_Laser_Beam_Exposure_Questionnaire.pdf">https://www.faa.gov/sites/faa.gov/files/aircraft/safety/report/laserinfo/FAA_Laser_Beam_Exposure_Questionnaire.pdf</a>
                            </td>
                            <td>
                                Use when a laser beam, is deliberately or inadvertently aimed at an aircraft, potentially distracting or temporarily blinding the pilot. Required when a laser illuminates the cockpit, the pilot experiences visual effects, or the flight safety is compromised.
                            </td>
                        </tr>
                        <tr>
                            <td>Incident Reporting for Hazardous Materials</td>
                            <td>
                                DOT F 5800.1<br>
                                <a target="_blank"  href="https://www.phmsa.dot.gov/sites/phmsa.dot.gov/files/docs/IncidentForm010105.pdf">https://www.phmsa.dot.gov/sites/phmsa.dot.gov/files/docs/IncidentForm010105.pdf</a>
                            </td>
                            <td>
                                Use to report hazardous materials incidents during transportation.<br>
                                Reference: <a target="_blank"  href="https://www.phmsa.dot.gov/hazmat-program-management-data-and-statistics/data-operations/incident-reporting">Incident Reporting | PHMSA</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Accident or Incident, Substantial aircraft damage or collision in flight</td>
                            <td>
                                NTSB website at: <a target="_blank"  href="https://www.ntsb.gov/Pages/aviationreport.aspx">Report an Aircraft Accident to the NTSB</a>
                            </td>
                            <td>
                                Required when an aircraft sustains substantial damage or is involved in a collision with another object (in the air or on the ground) that adversely affects its structural integrity, performance, or flight characteristics.<br>
                                Reference CFR for details: <a target="_blank"  href="https://www.ecfr.gov/current/title-49/subtitle-B/chapter-VIII/part-830">eCFR :: 49 CFR Part 830</a>
                            </td>
                        </tr>
                        <tr>
                            <td>Aviation Safety Reporting System</td>
                            <td>
                                <a target="_blank"  href="https://asrs.arc.nasa.gov/report/electronic.html">https://asrs.arc.nasa.gov/report/electronic.html</a>
                            </td>
                            <td>
                                A voluntary program that allows pilots, air traffic controllers, and others involved in aviation to confidentially report safety incidents without fear of punishment. This information is used to identify and address potential safety hazards in the aviation system.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h2>Maintenance</h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                         <tr>
                            <th scope="col" style="width:200px;">REPORT</th>
                            <th scope="col" style="width:300px;">FORM NAME/NUMBER</th>
                            <th scope="col" style="width:400px;">DESCRIPTION, WHEN REQUIRED</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Service Difficulty Report</td>
                            <td>
                                <a target="_blank"  href="https://sdrs.faa.gov/">https://sdrs.faa.gov/</a>
                            </td>
                            <td>
                                Report required by <a target="_blank"  href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-J/section-135.415">14 CFR Part 135.415</a><br>
                                Use to document any failure, malfunction, or defect in an aircraft or its components that affects its safe operation.<br>
                                Required when there are safety-related issues,
                            </td>
                        </tr>
                        <tr>
                            <td>Mechanical Interruption Report</td>
                            <td>
                                <a href="<?=site_url();?>/assets/MX-002 Mechanical Interruption Summary Report_Rev00.pdf" target="_blank">MIR form</a>
                            </td>
                            <td>
                                Report required by <a target="_blank"  href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-J/section-135.417">14 CFR 135.417</a><br>
                                Use to document events where mechanical issues caused disruptions to a flight. This helps track trends and identify potential safety concerns.<br>
                                Required when a mechanical problem results in interruption to a flight, unscheduled change of aircraft en route, unscheduled stop or diversion from a route, or premature engine removal before its scheduled maintenance due to a problem.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h2>Company Forms</h2>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col" style="width:200px;">REPORT</th>
                            <th scope="col" style="width:300px;">FORM NAME/NUMBER</th>
                            <th scope="col" style="width:400px;">DESCRIPTION, WHEN REQUIRED</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Safety Reports</td>
                            <td>
                                Use the Safety/Hazard report in the SMS System.<br>
                               <a href="https://part135sms.com/" target="_blank">eSMS</a>
                            </td>
                            <td>
                                Use to document any incident, situation, or observation that could potentially affect aviation safety.<br>
                                Required for accidents, incidents, near misses, hazards, and/or potential safety concerns.
                            </td>
                        </tr>
                        <tr>
                            <td>Suggestions, changes, Company Manual Feedback</td>
                            <td>
                                Use the Safety/Hazard report in the SMS System.<br>
                                  <a href="https://part135sms.com/" target="_blank">eSMS</a>
                            </td>
                            <td>
                                Report manual irregularities, suggest changes, improvements, additions.
                            </td>
                        </tr>
                        <tr>
                            <td>Department of Transportation/Economic Authority</td>
                            <td>
                                OST-4507<br>
                                <a target="_blank"  href="https://www.faa.gov/sites/faa.gov/files/OST-Form-4507-Air-Taxi-Operator-Registration-Amendments_0.pdf">https://www.faa.gov/sites/faa.gov/files/OST-Form-4507-Air-Taxi-Operator-Registration-Amendments_0.pdf</a>
                            </td>
                            <td>
                                Use to register aircraft with the Department of Transportation and apply for 298 Exemption.<br>
                                Required to be on board all aircraft for commercial operations. Passengers or Cargo.<br>
                                Ref:<br>
                                <a target="_blank"  href="https://www.faa.gov/about/office_org/headquarters_offices/avs/offices/afx/afs/afs200/afs260/exemptions">Air Transportation Division | Federal Aviation Administration</a><br><br>
                                <a target="_blank"  href="https://www.ecfr.gov/current/title-14/chapter-II/subchapter-A/part-298">eCFR :: 14 CFR Part 298</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>

				
					<!----->
					
                </div>
                
            </div>
        </div>
         
    </div>
</div>
 <style>
       
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 3px rgba(0,0,0,0.1);
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #ddd;
			font-size:14px;
        }
        
        th {
            background-color: #047bf8;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        a {
            color: #2980b9;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        @media screen and (max-width: 768px) {
            table {
                display: block;
                overflow-x: auto;
            }
            
            th, td {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
		.alert {
   
    font-size: 12px;
}
		td {
    word-break: break-word;    /* Break long words */
    overflow-wrap: break-word; /* Alternative property */
}/* td {
    white-space: nowrap;       /* Keep text on one line */
    overflow: hidden;         /* Hide overflow */
    text-overflow: ellipsis;  /* Add ... for overflow */
} */
    </style>
    
