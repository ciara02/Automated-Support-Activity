<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forward Template</title>

    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

           <!-- Include Bootstrap CSS -->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

</head>

<body>

    <p>{{ $data['sendMessage'] }}</p> 

    <div class="container">

        <div style="width: 100%;">
            <center>      
            <p id="reference_no1"><b>Reference No: </b><b><span>{{ $data['reference_num'] }}</span></b></p>
            <input type="hidden" name="quick_ref_input" id="hidden_reference_no1">
            <center>
        </div>

        <div style="width: 100%; margin-top: 15px;" id="ReportDetails">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="2"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Report and Project Information
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                <b>Report:</b> <span name="report_name" id="report_name" >{{ $data['report'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                <b>Project Type:</b> <span name="proj_type_name">{{ $data['projtype'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                <b>Status:</b> <span name="status_name" id="status_name">{{ $data['status'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                <b>Project Name:</b> <span name="projname_name">{{ $data['projname'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; margin-top: 15px;"  id="Activity"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Activity
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>Activity:</b> <span>{{ $data['act_details'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; text-align: center; margin-top: 20px;"  id="Activity_Details"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Activity Details
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                <b>Requester:</b> <span>{{ $data['act_details_req'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                <b>Product Engineer Only:</b> <span>{{ $data['product_engr'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                <b>Date Filed:</b> <span>{{ $data['date_filed'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;"></td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Copy to:</b> <span>{{ $data['copy_to'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Date Needed:</b> <span>{{ $data['date_needed'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Activity:</b> <span>{{ $data['act_details_activity'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Special Instruction:</b> <span>{{ $data['special_instr'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Reference Number:</b> <span>{{ $data['reference_num'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; text-align: center; margin-top: 20px;"  id="Contract_Details"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Contract Details
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Resellers:</b> <span>{{ $data['reseller'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Resellers Contact:</b> <span>{{ $data['reseller_contact'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Phone/Email:</b> <span>{{ $data['reseller_phone_email'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>(MSI if internal enablement)</b>
                                <b>End User:</b> <span>{{ $data['enduser_name'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>End User Contact:</b> <span>{{ $data['enduser_contact'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Phone/Email:</b> <span>{{ $data['enduser_email'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>End User Location:</b> <span>{{ $data['enduser_location'] }}</span>
                            </td>
                        </tr>

                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; text-align: center; margin-top: 20px;"  id="Activity_Summary_Report"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Activity Summary Report
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Activity Date:</b> <span>{{ $data['Act_date'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Activity Type:</b> <span>{{ $data['Activity_type'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Program:</b> <span>{{ $data['Program'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Product Line:</b> <span>{{ $data['Product_line'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Time Expected From Client:</b> <span>{{ $data['Time_expected1'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Time Reported to Client:</b> <span>{{ $data['Time_reported1'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Time Exited From Client:</b> <span>{{ $data['Time_exited1'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Engineer:</b> <span>{{ $data['engineer_name'] }}</span>
                            </td>
                            <td style="padding: 8px; border: 1px solid #010058;">
                                <b>Venue:</b> <span>{{ $data['Venue'] }}</span>
                            </td>
                        </tr>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>Send Copy To:</b> <span>{{ $data['Send_copy_to'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; margin-top: 15px;"  id="Participant_Position"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="2"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Participant and Position
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Check if formData is set and is an array --}}
                        @if (isset($data['formData']) && is_array($data['formData']))
                            {{-- Loop through each participantData in formData --}}
                            @foreach ($data['formData'] as $participantData)
                                <tr style="padding: 8px; border: 1px solid #010058;">
                                    <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                        <b>Participant:</b> <span> {{ $participantData['participant'] }} </span>
                                    </td>
                                    <td style="padding: 8px; border: 1px solid #010058; width: 50%;">
                                        <b>Position:</b> <span> {{ $participantData['position'] }} </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr style="padding: 8px; border: 1px solid #010058;">
                                <td colspan="2"
                                    style="padding: 8px; border: 1px solid #010058; text-align: center;">
                                    No data available.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <center>
        </div>



        <div style="width: 100%; margin-top: 15px;"  id="cust_req"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                I. Customer Requirements
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>Customer Requirements:</b> <span>{{ $data['customer_req'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; margin-top: 15px;" id="activity_done"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                II. Activity Done
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>Activity Done:</b> <span>{{ $data['Activity_Done'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>

        <div style="width: 100%; margin-top: 15px;" id="report_agreement"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3"
                                style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                III. Agreements
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <b>Agreements:</b> <span>{{ $data['Agreements'] }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <center>
        </div>


        <!-- Action Plan / Recommendation -->
        <div style="width: 100%; margin-top: 15px;" id="actionplan_recommendation"  class="section"> 
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3" style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Action Plan / Recommendation
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($data['ActionPlanRecommendation']) && is_array($data['ActionPlanRecommendation']))
                            @foreach ($data['ActionPlanRecommendation'] as $ActionPlan)
                                <tr style="padding: 8px; border: 1px solid #010058;">
                                    <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                        <b>Plan Target:</b> <span>{{ $ActionPlan['plantarget'] }}</span>
                                    </td>
                                    <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                        <b>Details:</b> <span>{{ $ActionPlan['details'] }}</span>
                                    </td>
                                    <td style="padding: 8px; border: 1px solid #010058; width: 33%;">
                                        <b>Plan Owner:</b> <span>{{ $ActionPlan['planowner'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr style="padding: 8px; border: 1px solid #010058;">
                                <td colspan="3" style="padding: 8px; border: 1px solid #010058; text-align: center;">
                                    No data available.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </center>
        </div>

        <!-- Attachments -->
        <div style="width: 100%; margin-top: 15px;" id="report_attachment"  class="section">
            <center>
                <table style="width: 90%; max-width: 90%;" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="3" style="color: yellow; padding: 8px; border: 2px solid #010058; text-align: center; background-color: #0400ff;">
                                Attachments
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="padding: 8px; border: 1px solid #010058;">
                            <td colspan="3" style="padding: 8px; border: 1px solid #010058;">
                                <p class="text" style="color: rgb(0, 0, 0);"><b>Attachments:</b></p>
                                @if (isset($data['attachments']) && is_array($data['attachments']))
                                    @foreach ($data['attachments'] as $attachment)
                                        <div id="fileDisplay" class="mt-3">
                                            <a href="{{ url($attachment) }}" target="_blank">{{ basename($attachment) }}</a>
                                        </div>
                                    @endforeach
                                @else
                                    <p>No file found.</p>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </center>
        </div>
    </div>

</body>

<!-- Include DataTables Buttons Extension JavaScript -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

</html>
