const exampleLogs = [
    { id: 1, status: "success", execution: { time: 10 } },
    { id: 2, status: "error", execution: { time: 5 } },
    { id: 3, status: "success", execution: { time: "15" } },
    { id: 4, status: "pending" },
    { id: 5, status: "invalid", execution: { time: 12 } },
];

function aggregateLogs(logs) {

    if (!Array.isArray(logs)) {
        throw new TypeError("logs must be an array");
    }

    let successTimeSum = 0;
    let successCount = 0;
    let failedCount = 0;
    let pendingCount = 0;

    for (const log of logs) {
        const status = log.status;

        if (status === "error") {
            failedCount++;
        } else if (status === "pending") {
            pendingCount++;
        }

        if (status === "success") {
            const execution = log.execution;

            if (!execution || execution.time === undefined || execution.time === null) {
                continue;
            }

            const time = Number(execution.time);

            if (!Number.isFinite(time) || time < 0) {
                continue;
            }

            successTimeSum += time;
            successCount++;
        }
    }

    const averageSuccessTime =
        successCount > 0 ? successTimeSum / successCount : 0;

    return {
        averageSuccessTime,
        failedCount,
        pendingCount,
    };
}

console.log(aggregateLogs(exampleLogs));
async function fetchAndAggregateLogs(url) {
    try {
        const response = await fetch(url);

        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }

        const logs = await response.json();
        const metrics = aggregateLogs(logs);

        return metrics;
    } catch (error) {
        console.error("Error fetching or aggregating logs:", error);
        throw error;
    }
}