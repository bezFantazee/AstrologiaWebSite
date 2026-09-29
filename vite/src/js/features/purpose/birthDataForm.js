import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";
import { Russian } from "flatpickr/dist/l10n/ru.js";

export function initPurposeForm() {

    const selects =
        document.querySelectorAll(".select-form");

    const zones =
        Intl.supportedValuesOf("timeZone");

    const userTZ =
        Intl.DateTimeFormat()
            .resolvedOptions()
            .timeZone;

    selects.forEach(select => {
        zones.forEach(timezone => {
            const option =
                document.createElement("option");

            option.value = timezone;
            option.textContent = timezone;

            select.appendChild(option);
        });

        if (zones.includes(userTZ)) {
            select.value = userTZ;
        }
    });

    const dateInputs =
        document.querySelectorAll(".input-date-form");

    dateInputs.forEach(input => {
        input.setAttribute("type", "text");

        flatpickr(input, {
            locale: Russian,
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d F Y",
            allowInput: true,
            placeholder: "Выберите дату...",
            disableMobile: true
        });
    });

    const timeInputs =
        document.querySelectorAll(".input-time-form");

    timeInputs.forEach(input => {
        input.setAttribute("type", "text");

        flatpickr(input, {
            locale: Russian,
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            disableMobile: true,
            allowInput: true
        });
    });
}