(function () {
    function updateTimer() {
        const timerWrapper = document.querySelector('.sl-timer-wrapper');
        if (!timerWrapper) return;

        const targetDateStr = timerWrapper.getAttribute('data-target');
        if (!targetDateStr) return;

        const targetDate = new Date(targetDateStr).getTime();
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            // Timer expired or date in past
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const dField = timerWrapper.querySelector('.sl-days');
        const hField = timerWrapper.querySelector('.sl-hours');
        const mField = timerWrapper.querySelector('.sl-minutes');
        const sField = timerWrapper.querySelector('.sl-seconds');

        if (dField) dField.innerText = String(days).padStart(2, '0');
        if (hField) hField.innerText = String(hours).padStart(2, '0');
        if (mField) mField.innerText = String(minutes).padStart(2, '0');
        if (sField) sField.innerText = String(seconds).padStart(2, '0');
    }

    // Initialize
    setInterval(updateTimer, 1000);
    updateTimer();
})();
