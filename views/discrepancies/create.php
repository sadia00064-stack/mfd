<div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="mb-3">Write-Up Discrepancy</h1>
                <p class="text-muted mb-4">Report aircraft discrepancy (Auto-filled from Flight Log)</p>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Discrepancy Entry Form</h5>
                        <small class="text-muted">Aircraft will be GROUNDED if severity = Airworthiness</small>
                    </div>
                    <div class="card-body">
                        <form id="discrepancyForm">
                            <!-- Auto-filled Fields -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="dateTime" class="form-label">Date/Time of Discovery</label>
                                    <input type="datetime-local" class="form-control" id="dateTime" data-testid="input-datetime" required="">
                                </div>
                                <div class="col-md-4">
                                    <label for="tailNumber" class="form-label">Aircraft Tail Number</label>
                                    <input type="text" class="form-control font-mono" id="tailNumber" value="N655BA" data-testid="input-tailnumber" required="" readonly="">
                                </div>
                                <div class="col-md-4">
                                    <label for="flightLog" class="form-label">Flight Log #</label>
                                    <input type="text" class="form-control font-mono" id="flightLog" value="92209_N655BA_1008" data-testid="input-flight-log" readonly="">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="location" class="form-label">Location (ICAO or Airport Name)</label>
                                    <input type="text" class="form-control" id="location" placeholder="e.g., KJAX or Jacksonville" data-testid="input-location" required="">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Discovery Phase</label>
                                    <select class="form-control" id="discoveryPhase" data-testid="select-discovery-phase" required="">
                                        <option value="preflight">Preflight</option>
                                        <option value="in-flight">In-Flight</option>
                                        <option value="postflight" selected="">Postflight</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Discrepancy Description</label>
                                <textarea class="form-control" id="description" rows="4" placeholder="Describe the discrepancy in detail..." data-testid="input-description" required=""></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Severity</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="airworthiness" value="airworthiness" data-testid="radio-airworthiness">
                                    <label class="form-check-label" for="airworthiness">
                                        <strong>Airworthiness</strong> (Aircraft cannot fly safely - AUTO-GROUNDS)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="severity" id="non-airworthiness" value="non-airworthiness" checked="" data-testid="radio-non-airworthiness">
                                    <label class="form-check-label" for="non-airworthiness">
                                        <strong>Non-Airworthiness</strong> (May be deferrable under MEL)
                                    </label>
                                </div>
                            </div>

                            <hr>

                            <!-- MEL Applicability Section -->
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="mb-3">MEL Applicability (PIC may defer if task type = O or M)</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label font-weight-bold">Is this deferrable under the MEL?</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="melDeferrable" id="melYes" value="yes" data-testid="radio-mel-yes">
                                            <label class="form-check-label" for="melYes">Yes - I can identify the MEL item</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="melDeferrable" id="melNo" value="no" checked="" data-testid="radio-mel-no">
                                            <label class="form-check-label" for="melNo">No - Requires PRM review</label>
                                        </div>
                                    </div>

                                    <!-- MEL Reference Selection -->
                                    <div id="melReferenceSection" style="display: none;">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="melReference" class="form-label">MEL Reference (ATA Code / System)</label>
                                                <select class="form-control" id="melReference" data-testid="select-mel-reference">
                                                    <option selected="" disabled="">Select MEL item</option>
                                                    <option value="25-21" data-task-type="M">25-21 - VHF Radio #1 (M)</option>
                                                    <option value="25-22" data-task-type="O">25-22 - VHF Radio #2 (O)</option>
                                                    <option value="49-10" data-task-type="M#">49-10 - APU Starter (M#)</option>
                                                    <option value="33-41" data-task-type="O">33-41 - Nav Light (O)</option>
                                                    <option value="34-11" data-task-type="M#">34-11 - Altimeter (M#)</option>
                                                    <option value="21-31" data-task-type="M">21-31 - Environmental Control System (M)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="melRevisionDate" class="form-label">MEL Revision / Date</label>
                                                <input type="text" class="form-control font-mono" id="melRevisionDate" placeholder="e.g., Rev 2.5 - 2025-01-01" data-testid="input-mel-revision-date">
                                                <small class="form-text text-muted">From MEL front page</small>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-info btn-sm" id="viewMelPdfBtn" data-testid="button-view-mel-pdf">
                                                <i class="bi bi-file-pdf"></i> View Full Operator MEL (PDF)
                                            </button>
                                            <small class="form-text text-muted">View the FAA-approved MEL document for reference</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="melPagePhoto" class="form-label">Upload MEL Page Photo (Optional)</label>
                                            <input class="form-control-file" type="file" id="melPagePhoto" accept="image/*,.pdf" data-testid="input-mel-page-photo">
                                            <small class="form-text text-muted">Photo of MEL page showing this item (for record)</small>
                                        </div>

                                        <!-- MEL Task Type Display -->
                                        <div id="melTaskTypeSection" style="display: none;">
                                            <div class="alert alert-info mb-3">
                                                <strong>MEL Task Type:</strong> <span id="melTaskType" class="font-weight-bold"></span>
                                                <p class="mb-0 mt-2" id="melTaskTypeDescription"></p>
                                            </div>

                                            <!-- For (O) or (M) tasks - PIC can defer -->
                                            <div id="picDeferralSection" style="display: none;">
                                                <div class="card border-success mb-3">
                                                    <div class="card-header bg-success text-white">
                                                        <strong>✓ PIC May Defer This Item</strong>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="checkbox" id="placardInstalled" data-testid="checkbox-placard-installed">
                                                            <label class="form-check-label" for="placardInstalled">
                                                                <strong>Placard Installed</strong> (Required)
                                                            </label>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label for="placardPhoto" class="form-label">Upload Placard Photo <span class="text-danger">*</span></label>
                                                            <input class="form-control-file" type="file" id="placardPhoto" accept="image/*" data-testid="input-placard-photo">
                                                            <small class="form-text text-muted">Required: Photo of installed placard</small>
                                                        </div>

                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="picAttestation" data-testid="checkbox-pic-attestation">
                                                            <label class="form-check-label" for="picAttestation">
                                                                <strong>I am trained/authorized and have completed all MEL-required (O)/(M) actions.</strong>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- For (M#) tasks - PIC blocked -->
                                            <div id="prmRequiredSection" style="display: none;">
                                                <div class="alert alert-warning">
                                                    <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                                                    <strong>Maintenance Required — Contact PRM</strong>
                                                    <p class="mb-0 mt-2">This MEL item requires maintenance action. Only the Person Responsible for Maintenance (PRM) can approve this deferral.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                                <div>
                                    <strong>Warning:</strong> 
                                    <ul class="mb-0 mt-2">
                                        <li>If severity = Airworthiness: Aircraft will be AUTO-GROUNDED immediately</li>
                                        <li>Discrepancy will be logged and PRM will be notified</li>
                                        <li>Flight Log will remain LOCKED until PRM review</li>
                                    </ul>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block btn-lg" data-testid="button-submit-discrepancy">
                                <i class="bi bi-save"></i> Submit Discrepancy
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>