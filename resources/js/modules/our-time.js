/**
 * Real-time calendar-aware relationship timer ("Our Time").
 * Displays exact Years, Months, Days, Hours, Minutes, Seconds + Totals.
 */
const STORAGE_KEY = 'anniversary_preview_start_date';

function pad(n) {
    return String(Math.max(0, n)).padStart(2, '0');
}

function computeCalendarDiff(startDate, now) {
    if (now <= startDate) {
        return {
            years: 0,
            months: 0,
            days: 0,
            hours: 0,
            minutes: 0,
            seconds: 0,
            totalDays: 0,
            totalHours: 0,
            totalMinutes: 0,
        };
    }

    let years = now.getFullYear() - startDate.getFullYear();
    let months = now.getMonth() - startDate.getMonth();
    let days = now.getDate() - startDate.getDate();
    let hours = now.getHours() - startDate.getHours();
    let minutes = now.getMinutes() - startDate.getMinutes();
    let seconds = now.getSeconds() - startDate.getSeconds();

    if (seconds < 0) {
        seconds += 60;
        minutes -= 1;
    }
    if (minutes < 0) {
        minutes += 60;
        hours -= 1;
    }
    if (hours < 0) {
        hours += 24;
        days -= 1;
    }
    if (days < 0) {
        const prevMonthLastDay = new Date(now.getFullYear(), now.getMonth(), 0).getDate();
        days += prevMonthLastDay;
        months -= 1;
    }
    if (months < 0) {
        months += 12;
        years -= 1;
    }

    const diffMs = now.getTime() - startDate.getTime();
    const totalMinutes = Math.floor(diffMs / 60000);
    const totalHours = Math.floor(diffMs / 3600000);
    const totalDays = Math.floor(diffMs / 86400000);

    return {
        years,
        months,
        days,
        hours,
        minutes,
        seconds,
        totalDays,
        totalHours,
        totalMinutes,
    };
}

export function initOurTime(config) {
    const counterRoot = document.getElementById('our-time-counter');
    if (!counterRoot) {
        return () => {};
    }

    const defaultIso = counterRoot.dataset.startDate || config?.dates?.relationship_start || '2023-12-11T19:30:00';
    const defaultLabel = config?.dates?.relationship_start_display || defaultIso;

    const yearsEl = document.getElementById('counter-years');
    const monthsEl = document.getElementById('counter-months');
    const daysEl = document.getElementById('counter-days');
    const hoursEl = document.getElementById('counter-hours');
    const minutesEl = document.getElementById('counter-minutes');
    const secondsEl = document.getElementById('counter-seconds');
    const totalDaysEl = document.getElementById('counter-total-days');
    const totalHoursEl = document.getElementById('counter-total-hours');
    const totalMinutesEl = document.getElementById('counter-total-minutes');
    const labelEl = document.getElementById('our-time-start-label');

    const dateInput = document.getElementById('custom-start-date-input');
    const applyBtn = document.getElementById('apply-custom-date-btn');
    const resetBtn = document.getElementById('reset-custom-date-btn');

    let activeIso = localStorage.getItem(STORAGE_KEY) || defaultIso;

    const toLocalInputValue = (date) => {
        const y = date.getFullYear();
        const m = pad(date.getMonth() + 1);
        const d = pad(date.getDate());
        const hh = pad(date.getHours());
        const mm = pad(date.getMinutes());
        return `${y}-${m}-${d}T${hh}:${mm}`;
    };

    const syncLabel = (isCustom) => {
        const d = new Date(activeIso);
        if (Number.isNaN(d.getTime())) {
            return;
        }
        if (dateInput) {
            dateInput.value = toLocalInputValue(d);
        }
        if (labelEl) {
            labelEl.textContent = isCustom
                ? `${d.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' })} (Preview)`
                : defaultLabel;
        }
    };

    const tick = () => {
        const start = new Date(activeIso);
        if (Number.isNaN(start.getTime())) {
            return;
        }
        const diff = computeCalendarDiff(start, new Date());
        if (yearsEl) yearsEl.textContent = pad(diff.years);
        if (monthsEl) monthsEl.textContent = pad(diff.months);
        if (daysEl) daysEl.textContent = pad(diff.days);
        if (hoursEl) hoursEl.textContent = pad(diff.hours);
        if (minutesEl) minutesEl.textContent = pad(diff.minutes);
        if (secondsEl) secondsEl.textContent = pad(diff.seconds);
        if (totalDaysEl) totalDaysEl.textContent = diff.totalDays.toLocaleString();
        if (totalHoursEl) totalHoursEl.textContent = diff.totalHours.toLocaleString();
        if (totalMinutesEl) totalMinutesEl.textContent = diff.totalMinutes.toLocaleString();
    };

    syncLabel(Boolean(localStorage.getItem(STORAGE_KEY)));
    tick();
    const timerId = window.setInterval(tick, 1000);

    const onApply = () => {
        if (!dateInput?.value) {
            return;
        }
        const parsed = new Date(dateInput.value);
        if (Number.isNaN(parsed.getTime())) {
            return;
        }
        activeIso = parsed.toISOString();
        localStorage.setItem(STORAGE_KEY, activeIso);
        syncLabel(true);
        tick();
    };

    const onReset = () => {
        localStorage.removeItem(STORAGE_KEY);
        activeIso = defaultIso;
        syncLabel(false);
        tick();
    };

    applyBtn?.addEventListener('click', onApply);
    resetBtn?.addEventListener('click', onReset);

    return () => {
        window.clearInterval(timerId);
        applyBtn?.removeEventListener('click', onApply);
        resetBtn?.removeEventListener('click', onReset);
    };
}
