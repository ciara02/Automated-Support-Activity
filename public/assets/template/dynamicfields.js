document.addEventListener('DOMContentLoaded', function () {
    var category = document.getElementById('report_name').textContent;
    var status = document.getElementById('status_name').textContent;
    console.log('Report Template:', category);
    console.log('Status Template:', status);

    document.querySelectorAll('.section').forEach(section => section.style.display = 'none');

   // Show the required cards if conditions are met
        ///////////////////////////// Support Request //////////////////////////
        if (category === 'Support Request' && status === 'Pending') {
            document.getElementById('Activity_Details').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
        }
        if ((category === 'Support Request') && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('Activity_Details').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('cust_req').style.display = '';
            document.getElementById('activity_done').style.display = '';
            document.getElementById('report_agreement').style.display = '';
            document.getElementById('actionplan_recommendation').style.display = '';
            document.getElementById('report_attachment').style.display = '';
          
        }

        ///////////////////////////// iSupport Services || Client Calls || Partner Enablement/Recruitment || Supporting Activity //////////////////////////

        if ((category === 'iSupport Services' || category === 'Client Calls' || category === 'Partner Enablement/Recruitment' || category === 'Supporting Activity') && status === 'Pending') {
            document.getElementById('Activity').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
            document.getElementById('report_attachment').style.display = '';

        }
        if ((category === 'iSupport Services' || category === 'Client Calls' || category === 'Partner Enablement/Recruitment' || category === 'Supporting Activity') && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('Activity').style.display = '';
            document.getElementById('Contract_Details').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('cust_req').style.display = '';
            document.getElementById('activity_done').style.display = '';
            document.getElementById('report_agreement').style.display = '';
            document.getElementById('actionplan_recommendation').style.display = '';
            document.getElementById('report_attachment').style.display = '';
          
        }

        ///////////////////////////// Internal Enablement //////////////////////////

        if (category === 'Internal Enablement' && status === 'Pending') {
            document.getElementById('Activity').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
        }

        if (category === 'Internal Enablement' && (status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('Activity').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
            document.getElementById('Participant_Position').style.display = '';
            document.getElementById('cust_req').style.display = '';
            document.getElementById('activity_done').style.display = '';
            document.getElementById('report_agreement').style.display = '';
            document.getElementById('actionplan_recommendation').style.display = '';
            document.getElementById('report_attachment').style.display = '';
          

        }

        ///////////////////////////// Skills Development //////////////////////////
        if ((category === 'Skills Development' || category === 'Others') && (status === 'Pending' || status === 'Cancelled' || status === 'Activity Report being created' || status === 'Completed')) {
            document.getElementById('Activity').style.display = '';
            document.getElementById('Activity_Summary_Report').style.display = '';
            document.getElementById('report_attachment').style.display = '';
          
        }
    
});
