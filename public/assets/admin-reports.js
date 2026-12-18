(function () {
'use strict';

const correctColor = '#4b986c';
const missedColor = '#c97d65';

Chart.defaults.font.family = '"DM Sans", sans-serif';
Chart.defaults.color = '#71817a';

const overallCanvas = document.getElementById('overallAnswerChart');
if (overallCanvas) {
    const correct = Number(overallCanvas.dataset.correct);
    const missed = Number(overallCanvas.dataset.missed);
    const total = correct + missed;

    new Chart(overallCanvas, {
        type: 'doughnut',
        data: {
            labels: ['Correct', 'Missed, including skipped'],
            datasets: [{
                data: [correct, missed],
                backgroundColor: [correctColor, missedColor],
                borderWidth: 0,
                hoverOffset: 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label(context) {
                            const count = Number(context.parsed);
                            const percent = total > 0 ? Math.round(count / total * 100) : 0;
                            return `${context.label}: ${count} (${percent}%)`;
                        },
                    },
                },
            },
        },
    });
}

const subjectCanvas = document.getElementById('subjectAccuracyChart');
if (subjectCanvas) {
    const subjects = JSON.parse(subjectCanvas.dataset.chart);

    new Chart(subjectCanvas, {
        type: 'bar',
        data: {
            labels: subjects.map(subject => subject.label),
            datasets: [
                {
                    label: 'Correct',
                    data: subjects.map(subject => subject.correctPercent),
                    backgroundColor: correctColor,
                    borderRadius: 4,
                    barThickness: 16,
                },
                {
                    label: 'Missed, including skipped',
                    data: subjects.map(subject => subject.missedPercent),
                    backgroundColor: missedColor,
                    borderRadius: 4,
                    barThickness: 16,
                },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    min: 0,
                    max: 100,
                    stacked: true,
                    ticks: {
                        callback: value => `${value}%`,
                    },
                    grid: { color: '#edf1ed' },
                },
                y: {
                    stacked: true,
                    grid: { display: false },
                    ticks: { autoSkip: false },
                },
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label(context) {
                            const subject = subjects[context.dataIndex];
                            const count = context.datasetIndex === 0 ? subject.correct : subject.missed;
                            return `${context.dataset.label}: ${count} (${Math.round(context.parsed.x)}%)`;
                        },
                        footer(items) {
                            const subject = subjects[items[0].dataIndex];
                            return `${subject.practiceSets} practice sets · ${subject.responses} responses`;
                        },
                    },
                },
            },
        },
    });
}
})();
