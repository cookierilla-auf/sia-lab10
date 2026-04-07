document.addEventListener('DOMContentLoaded', function() {
    
    // Fetch data from our PHP API
    fetch('api.php')
        .then(response => response.json())
        .then(data => {
            
            // --- Init Chart 1: Revenue ---
            new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: data.revenue.labels,
                    datasets: [{ label: 'Total Revenue ($)', data: data.revenue.values, borderColor: 'rgba(75, 192, 192, 1)', backgroundColor: 'rgba(75, 192, 192, 0.2)', borderWidth: 2, fill: true }]
                }
            });

            // --- Init Chart 2: Monthly ---
            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: data.monthly.labels,
                    datasets: [{ label: 'Monthly Revenue ($)', data: data.monthly.values, backgroundColor: 'rgba(54, 162, 235, 0.6)', borderColor: 'rgba(54, 162, 235, 1)', borderWidth: 1 }]
                }
            });

            // --- Init Chart 3: Products ---
            new Chart(document.getElementById('productChart'), {
                type: 'bar',
                data: {
                    labels: data.products.labels,
                    datasets: [{ label: 'Revenue per Product ($)', data: data.products.values, backgroundColor: 'rgba(255, 159, 64, 0.6)', borderColor: 'rgba(255, 159, 64, 1)', borderWidth: 1 }]
                }
            });

            // --- Init Chart 4: Customers ---
            new Chart(document.getElementById('customerChart'), {
                type: 'bar',
                data: {
                    labels: data.customers.labels,
                    datasets: [{ label: 'Total Spent ($)', data: data.customers.values, backgroundColor: 'rgba(153, 102, 255, 0.6)', borderColor: 'rgba(153, 102, 255, 1)', borderWidth: 1 }]
                },
                options: { indexAxis: 'y' }
            });

            // --- Init Calendar ---
            var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                initialView: 'dayGridMonth',
                initialDate: '1996-07-01', 
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
                events: data.calendar, // Plug in the calendar data from our API
                displayEventTime: false
            });
            calendar.render();

        })
        .catch(error => console.error('Error fetching data:', error));
});