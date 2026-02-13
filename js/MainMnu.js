$(document).ready(function () {
    // showGraph();
});


function showGraph() {
    $.post('ajax/estadgraph.php', function (data) {
        var mestad = [];
        for (var i in data) {
            mestad.push(data[i].Ingresos);
            mestad.push(data[i].Pagar);
            mestad.push(data[i].Pagado);
            mestad.push(data[i].Saldo);
        }

        var chartdata = {
            labels: ['Ingresos', 'Pagar', 'pagado', 'Saldo'],
            datasets: [
                {
                    label: 'MIS INGRESOS y GASTOS',
                    backgroundColor: [
                        'rgba(19, 9, 243, 0.8)',
                        'rgba(152, 8, 8, 0.8)',
                        'rgba(4, 89, 6, 0.8)',
                        'rgba(82, 7, 146, 0.8)',
                    ],
                    borderColor: [
                        'rgba(19, 9, 243, 0.8)',
                        'rgba(152, 8, 8, 0.8)',
                        'rgba(4, 89, 6, 0.8)',
                        'rgba(82, 7, 146, 0.8)',
                    ],
                    borderWidth: 1,
                    hoverBackgroundColor: '#2874A6',
                    hoverBorderColor: '#5DADE2',
                    data: mestad,
                },
            ],
            options: {
                scales: {
                    yAxes: [
                        {
                            ticks: {
                                beginAtZero: true,
                            },
                        },
                    ],
                },
                legend: {
                    display: true,
                    labels: {
                        /*fontColor: 'rgb(27, 79, 114)',*/
                        fontColor: 'black',
                    },
                },
            },
        };
        var graphTarget = $('#Tablero_0');
        var barGraph = new Chart(graphTarget, {
            type: 'horizontalBar',
            data: chartdata,
        });
    });
}
