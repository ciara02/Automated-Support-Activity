<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forward Template</title>
</head>

<body>
    <div id="displayData">
        @if ($data)
            <p>Report: {{ $data['report'] }}</p>
            <p>Status: {{ $data['status'] }}</p>
            <p>Project Type: {{ $data['projtype'] }}</p>
            <p>Project Name: {{ $data['projname'] }}</p>
            <p>Reference Number: {{ $data['reference_num'] }}</p>
            <p>Activity Details: {{ $data['act_details'] }}</p>
            <p>Requester: {{ $data['act_details_req'] }}</p>
            <p>Product Engineer Only: {{ $data['product_engr'] }}</p>
            <p>Date Filed: {{ $data['date_filed'] }}</p>
            <p>Activity Details: {{ $data['act_details_activity'] }}</p>
            <p>Copy To: {{ $data['copy_to'] }}</p>
            <p>Date Needed: {{ $data['date_needed'] }}</p>
            <p>Special Instruction: {{ $data['special_instr'] }}</p>
            <p>Reseller: {{ $data['reseller'] }}</p>
            <p>Reseller Contact: {{ $data['reseller_contact'] }}</p>
            <p>Reseller Email: {{ $data['reseller_phone_email'] }}</p>
            <p>End User Name: {{ $data['enduser_name'] }}</p>
            <p>End User Contact: {{ $data['enduser_contact'] }}</p>
            <p>End User Email: {{ $data['enduser_email'] }}</p>
            <p>End User Location: {{ $data['enduser_location'] }}</p>
            <p>Activity Date: {{ $data['Act_date'] }}</p>
            <p>Activity Type: {{ $data['Activity_type'] }}</p>
            <p>Program: {{ $data['Program'] }}</p>
            <p>Product Line: {{ $data['Product_line'] }}</p>
            <p>Time Expected: {{ $data['Time_expected1'] }}</p>
            <p>Time Reported: {{ $data['Time_reported1'] }}</p>
            <p>Time Exited: {{ $data['Time_exited1'] }}</p>
            <p>Engineer: {{ $data['engineer_name'] }}</p>
            <p>Venue: {{ $data['Venue'] }}</p>
            <p>Send Copy To: {{ $data['Send_copy_to'] }}</p>
            <p>Customer Requirements: {{ $data['customer_req'] }}</p>
            <p>Activity Done: {{ $data['Activity_Done'] }}</p>
            <p>Agreements: {{ $data['Agreements'] }}</p>

            {{-- Participants and Position --}}
            @if (isset($data['formData']) && is_array($data['formData']))
                @foreach ($data['formData'] as $participantData)
                    <p>Participant: {{ $participantData['participant'] }} Position: {{ $participantData['position'] }}
                    </p>
                @endforeach
            @else
                <p>No data available.</p>
            @endif

            {{-- Action Plan and Recommendation --}}
            @if (isset($data['ActionPlanRecommendation']) && is_array($data['ActionPlanRecommendation']))
                @foreach ($data['ActionPlanRecommendation'] as $ActionPlan)
                    <p>Plan Target: {{ $ActionPlan['plantarget'] }} Details: {{ $ActionPlan['details'] }} Plan Owner:
                        {{ $ActionPlan['planowner'] }}</p>
                @endforeach
            @else
                <p>No data available.</p>
            @endif

        {{-- Attachments --}}
        <p class="text" style="color: rgb(0, 0, 0);">Attachments:</p>
        @if (isset($data['attachments']) && is_array($data['attachments']))
            @foreach ($data['attachments'] as $attachment)
                <div id="fileDisplay" class="mt-3">
                    <a href="{{ url($attachment) }}" target="_blank">{{ basename($attachment) }}</a>
                </div>
            @endforeach
        @else
            <p>No file found.</p>
        @endif
    @else
        <p>No data found.</p>
        @endif

    </div>


<!-- In your Blade view -->
<form action="{{ route('send.email') }}" method="POST">
    @csrf
    <input type="hidden" name="data" value="{{ json_encode($data) }}">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <button type="submit">Send to Email</button>
</form>




</body>

</html>
