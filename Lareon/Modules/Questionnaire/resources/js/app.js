import ApexCharts from 'apexcharts'

const chartForm = document.querySelector('#inboxLineChartForm');
const inboxLineChart = document.querySelector('#inboxLineChart');

if (chartForm && inboxLineChart) {
    chartForm.addEventListener('submit', e => {
        e.preventDefault()
        const fromDate = chartForm.querySelector('[name="fromDate"]').value
        const toDate = chartForm.querySelector('[name="toDate"]').value
        const range = chartForm.querySelector('[name="range"]').value ?? 'month';
        const url = `/tkadmin/ajax/questionnaire/analytics?fromDate=${fromDate}&toDate=${toDate}&range=${range}`

        fetch(url)
            .then(res => res.json())
            .then(data => {
                const options = {
                    chart: {
                        type: 'area',
                        height: 400,
                        width:'100%'
                    },
                    stroke: {
                        curve: 'smooth',
                        width:1
                    },
                    series: data.data.series,
                    xaxis: {
                        categories: data.data.categories
                    },
                    dataLabels: {
                        enabled: false
                    },
                };
                const chart = new ApexCharts(inboxLineChart, options);
                chart.render();
            });
    });
}
