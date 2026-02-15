@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Calendrier des Rendez-vous</h2>
    <div id='calendar'></div>
</div>

<!-- Styles for calendar -->
<style>
    #calendar {
        max-width: 100%;
        margin: 40px auto;
    }
</style>

<!-- FullCalendar Initialization -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'fr',
            events: @json($events), // Ensure this data is correctly passed from controller
            eventClick: function(info) {
                alert('Rendez-vous: ' + info.event.title + '\n' + info.event.start);
            }
        });

        calendar.render();
    });
</script>
@endsection
