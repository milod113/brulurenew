import './bootstrap';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from '@fullcalendar/core/locales/fr';

document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    if (calendarEl) {
        const calendar = new Calendar(calendarEl, {
            plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
            locale: frLocale,
            initialView: 'dayGridMonth',
            events: function(info, successCallback, failureCallback) {
                // Fetch events from the backend using the Laravel route
                fetch('/rendezvous/events')
                    .then(response => response.json())
                    .then(data => {
                        // Pass the data to the calendar
                        successCallback(data);
                    })
                    .catch(error => {
                        // Handle errors
                        failureCallback(error);
                    });
            }
        });

        calendar.render();
    }
});
