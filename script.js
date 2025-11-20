document.addEventListener('DOMContentLoaded', function() {
    fetch('fetch_reports.php') 
    .then(response => response.json())
    .then(data => {
        document.getElementById('report-count').innerText = data.totalReports;
    })
    .catch(error => console.error('Error fetching report data:', error));
});
