function barChart(labels, chartData1, chartDataLabel1, chartData2, chartDataLabel2, chartId, stacked) {
    if (typeof(stacked) === 'undefined') {
        stacked = false;
    }
    var barColor = ['#F6691C', '#701851'];
    if (stacked) {
        barColor = ['#701851', '#F6691C'];
    }
    var fontSize = 12;
    let screenWidth = $(document).width();
    if (screenWidth > 1200) {
        fontSize = 14;
    } else if (screenWidth > 991) {
        fontSize = 12;
    } else if (screenWidth > 767) {
        fontSize = 10;
    } else if (screenWidth > 576) {
        fontSize = 8;
    }
    var chartElement = document.getElementById(chartId);
    if (typeof(chartElement) !== 'undefined' && chartElement != null) {
        const data = {
            labels: labels,
            datasets: [
                {
                    label: chartDataLabel1,
                    data: chartData1,
                    borderColor: barColor[0],
                    backgroundColor: barColor[0],
                    barPercentage: 0.95,
                    borderRadius: 5
                },
                {
                    label: chartDataLabel2,
                    data: chartData2,
                    borderColor: barColor[1],
                    backgroundColor: barColor[1],
                    barPercentage: 0.95,
                    borderRadius: 5
                },
            ]
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                render: false,
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: stacked,
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            minRotation: 20,
                            font: {
                                size: fontSize,
                                color: '#262626',
                                weight: 'bold'
                            }
                        },
                    },
                    y: {
                        min: 0,
                        stacked, stacked,
                        grid: {
                            display: true,
                            color: '#efefef',
                        },
                        ticks: {
                            callback: function(value, index, values) {
                                if (Math.floor(value) === value) {
                                    return value;
                                }
                            },
                            font: {
                                color: '#262626',
                                size: fontSize,
                                weight: 'bold'
                            }
                        },
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: fontSize,
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxHeight: 10,
                        },
                    },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        bodyColor: '#000000',
                        bodySpacing: 15,
                        titleColor: '#000000',
                        titleMarginBottom: 15,
                        padding: 15,
                        usePointStyle: true,
                        borderColor: '#ebedee',
                        borderWidth: 2,
                        callbacks: {
                            labelPointStyle: function(context) {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0,
                                };
                            },
                            label: function(context) {
                                var label = '  '+context.dataset.label || '';
                                if (context.parsed.y !== null) {
                                    label += ' '+context.parsed.y;
                                }
                                return label;
                            },
                        },
                    }
                },
            },
        };
        if(typeof charts[chartId] == "undefined") {
            charts[chartId] = new (function() {
                this.chart = new Chart(chartElement, config, data);
            })();
        } else {
            charts[chartId].chart.destroy();
            charts[chartId].chart = new Chart(chartElement, config, data);
        }
    }
}

function barChartSingle(labels, chartData, chartDataLabel, chartId) {
    var chartElement = document.getElementById(chartId);
    var barColor = '#701851';
    if (chartDataLabel == 'Sanitization' || chartDataLabel == 'Dispense Events') {
        barColor = '#F6691C';
    }
    var fontSize = 12;
    let screenWidth = $(document).width();
    if (screenWidth > 1200) {
        fontSize = 14;
    } else if (screenWidth > 991) {
        fontSize = 12;
    } else if (screenWidth > 767) {
        fontSize = 10;
    } else if (screenWidth > 576) {
        fontSize = 8;
    }
    if (typeof(chartElement) !== 'undefined' && chartElement != null) {
        const data = {
            labels: labels,
            datasets: [
                {
                    label: chartDataLabel,
                    data: chartData,
                    borderColor: barColor,
                    backgroundColor: barColor,
                    barPercentage: 0.95,
                    categoryPercentage: 0.6,
                    borderRadius: 5
                }
            ]
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                render: false,
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true,
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            minRotation: 20,
                            font: {
                                color: '#262626',
                                size: fontSize,
                                weight: 'bold'
                            }
                        },
                    },
                    y: {
                        min: 0,
                        stacked: true,
                        grid: {
                            display: true,
                            color: '#efefef',
                        },
                        ticks: {
                            callback: function(value, index, values) {
                                if (Math.floor(value) === value) {
                                    return value;
                                }
                            },
                            font: {
                                color: '#262626',
                                size: fontSize,
                                weight: 'bold'
                            }
                        },
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: fontSize,
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxHeight: 10,
                        },
                    },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        bodyColor: '#000000',
                        bodySpacing: 15,
                        titleColor: '#000000',
                        titleMarginBottom: 15,
                        padding: 15,
                        usePointStyle: true,
                        borderColor: '#ebedee',
                        borderWidth: 2,
                        callbacks: {
                            labelPointStyle: function(context) {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0,
                                };
                            },
                            label: function(context) {
                                var label = '  '+context.dataset.label || '';
                                if (context.parsed.y !== null) {
                                    label += ' '+context.parsed.y;
                                }
                                return label;
                            },
                        },
                    }
                },
            },
        };

        if(typeof charts[chartId] == "undefined") {
            charts[chartId] = new (function() {
                this.chart = new Chart(chartElement, config, data);
            })();
        } else {
            charts[chartId].chart.destroy();
            charts[chartId].chart = new Chart(chartElement, config, data);
        }
    }
}


function doughnutChart(labels, chartData, chartId) {
    let screenWidth = $(document).width();
    let legendPosition = 'right';
    if (screenWidth < 768) {
        legendPosition = 'top';
    }
    var fontSize = 12;
    if (screenWidth > 1200) {
        fontSize = 14;
    } else if (screenWidth > 991) {
        fontSize = 12;
    } else if (screenWidth > 767) {
        fontSize = 10;
    } else if (screenWidth > 576) {
        fontSize = 8;
    }
    var chartElement = document.getElementById(chartId);
    if (typeof(chartElement) !== 'undefined' && chartElement != null) {
        var backgroundColors = ['#701851', '#25B9C0', '#F6691C', '#83898e', '#0A286A', '#FAB217', '#3c8dbc', '#39cccc', '#3d9970', '#adb5bd'];

        const data = {
            labels: labels,
            datasets: [{
                data: chartData,
                backgroundColor: backgroundColors,
            }]
        };

        var options = {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: {
                    display: true,
                    position: legendPosition,
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxHeight: 10,
                        size: fontSize,
                    }
                },
                tooltip: {
                    backgroundColor: '#FFFFFF',
                    bodyColor: '#000000',
                    bodySpacing: 15,
                    titleColor: '#000000',
                    titleMarginBottom: 15,
                    padding: 15,
                    usePointStyle: true,
                    borderColor: '#ebedee',
                    borderWidth: 2,
                    callbacks: {
                        labelPointStyle: function(context) {
                            return {
                                pointStyle: 'circle',
                                rotation: 0,
                            };
                        },
                    },
                }
            }
        };

        const config = {
            type: 'doughnut',
            data: data,
            options: options
        };

        var myChart = new Chart(chartElement, config, data);
    }
}

function lineChart(labels, chartData, chartId, displayLegend, showPercentageSign) {
    /*if (typeof(displayLegend) === 'undefined' || displayLegend) {
        displayLegend = false;
    }*/
    displayLegend = true;
    if (typeof(showPercentageSign) === 'undefined') {
        showPercentageSign = false;
    }
    var chartElement = document.getElementById(chartId);
    var color = [];
    color[0] = {'color':'#0A286A', 'gradient': 'rgba(10, 40, 106, 1)', 'gradient1': 'rgba(10, 40, 106, 0)'};
    color[1] = {'color':'#701851', 'gradient': 'rgba(112, 24, 81, 1)', 'gradient1': 'rgba(112, 24, 81, 0)'};

    var fontSize = 12;
    let screenWidth = $(document).width();
    if (screenWidth > 1200) {
        fontSize = 14;
    } else if (screenWidth > 991) {
        fontSize = 12;
    } else if (screenWidth > 767) {
        fontSize = 10;
    } else if (screenWidth > 576) {
        fontSize = 8;
    }
    const ctx = chartElement.getContext("2d");
    var gradient = "";

    if (typeof(chartElement) !== 'undefined' && chartElement != null) {
        var datasets = [];
        let i=0
        $.each(chartData, function(key, value) {
            gradient = ctx.createLinearGradient(0, 0, 0, 400);
            //gradient.addColorStop(0, color[i]['gradient']);
            //gradient.addColorStop(1, color[i]['gradient1']);
            datasets.push({
                label: key,
                data: value,
                borderColor: color[i]['color'],
                backgroundColor: gradient,
                barPercentage: 0.95,
                categoryPercentage: 0.6,
                lineTension: 0.8,
                pointBackgroundColor: color[i]['color'],
                cubicInterpolationMode: 'monotone',
                radius: 0,
                hoverRadius: 4,
            });
            i++;
        });
        const data = {
            labels: labels,
            datasets: datasets
        };

        const config = {
            type: 'line',
            data: data,
            options: {
                render: false,
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                scales: {
                    x: {
                        grid: {
                            drawOnChartArea: false,
                        },
                        ticks: {
                            font: {
                                size: fontSize,
                                color: '#262626',
                                weight: 'bold'
                            },
                            minRotation: 20,
                            padding: 10
                        },
                    },
                    y: {
                        min: 0,
                        grid: {
                            display: true,
                            color: '#efefef',
                        },
                        ticks: {
                            font: {
                                size: fontSize,
                                color: '#262626',
                                weight: 'bold'
                            },
                            callback: function(value, index, values) {
                                if (Math.floor(value) === value) {
                                    if (showPercentageSign) {
                                        value = value + "%";
                                    }
                                    return value;
                                }
                            },
                            padding: 5
                        },
                    }
                },
                plugins: {
                    legend: {
                        display: displayLegend,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxHeight: 10,
                            font: {
                                size: fontSize,
                            },
                        },
                    },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        bodyColor: '#000000',
                        bodySpacing: 15,
                        titleColor: '#000000',
                        titleMarginBottom: 15,
                        padding: 15,
                        usePointStyle: true,
                        borderColor: '#ebedee',
                        borderWidth: 2,
                        callbacks: {
                            labelPointStyle: function(context) {
                                return {
                                    pointStyle: 'circle',
                                    rotation: 0,
                                };
                            },
                            label: function(context) {
                                var label = '  '+context.dataset.label || '';
                                if (context.parsed.y !== null) {
                                    label += ' '+context.parsed.y;
                                    if (showPercentageSign) {
                                        label += '%';
                                    }
                                }
                                return label;
                            },
                        },
                    },
                },
            },
        };

        if(typeof charts[chartId] == "undefined") {
            charts[chartId] = new (function() {
                this.chart = new Chart(chartElement, config, data);
            })();
        } else {
            charts[chartId].chart.destroy();
            charts[chartId].chart = new Chart(chartElement, config, data);
        }
    }
}

function random_rgb() {
    var o = Math.round, r = Math.random, s = 255;
    return 'rgb(' + o(r()*s) + ',' + o(r()*s) + ',' + o(r()*s) + ')';
}
