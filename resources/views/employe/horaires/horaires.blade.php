@extends('employe.layout.layout')

@section('content')



<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Horaires de  travail</h1>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

          </div>
          <div class="col-sm-6">
            <div class="breadcrumb float-sm-right">
                
           </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Main content -->
    <section class="content">


    <!DOCTYPE html>
<html>
  <head>

    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <script>



document.addEventListener('DOMContentLoaded', function() {
  
  const calendarEl = document.getElementById('calendar')
  const events = <?php echo json_encode($events); ?>; // Access events from controller

  $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });


  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: {
         left: 'prev,next today', 
         center: 'title', 
         right:'dayGridMonth,timeGridWeek,timeGridDay'

                    },
      
                   
 
           
    

   // events: [],
   events: events.map((event) => ({ 
      id : event.id,
      title: event.title,
      start: event.start,
      end: event.end,
      color: event.color,
      

    })), 






    // faire liste des collégues 
eventClick: function(info){

var id = info.event.id;
const start = moment(info.event.start).format('YYYY-MM-DD'); // Use moment.js for formatting
const end = moment(info.event.end).format('YYYY-MM-DD');





console.log(id);
console.log(start);
console.log(end);


 // Display modal
 $('#EventModal').modal('toggle');



// Send AJAX request to fetch colleagues
$.ajax({
    url: "{{ route('employe.fetch-colleagues') }}",
    method: 'GET', 
    dataType: 'json',
    data: {
      eventId: id,
      eventStart: start,
      eventEnd: end
    },
    success: function(colleaguesData) {

console.log(colleaguesData);

      // Update modal content
      const modalBody = $('#EventModal .modal-body');
      modalBody.empty(); // Clear existing content

      if (colleaguesData.length > 0) {
        const colleagueList = $('<ul class="list-group list-group-flush"></ul>');
        colleaguesData.forEach(colleague => {
          const listItem = $('<li class="list-group-item"></li>');
          const nom = colleague.employe.nom; 
          const prenom = colleague.employe.prenom; 
          listItem.text(`${nom} - ${prenom}`);
          colleagueList.append(listItem);
        });
        modalBody.append(colleagueList);
      } else {
        modalBody.append('<p class="text-muted">Aucun collègue pour cet événement.</p>');
      }























    },
    error: function(error) {
      console.error('Error fetching colleagues:', error);
    }
  });




















},//end click function delete

























    



        });



       



        calendar.render()







        










      })

    </script>
    <style>
      .fc-event {
    font-size: 18px; /* Set font size for all events */

    
    height: 50px;
    display: flex;
    flex-wrap: wrap;
    align-content: center;

}

    </style>
  </head>
  <body>
    <div id='calendar' ></div>


    
    <div class="modal" id="EventModal"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="color : #68CBCC">Liste des collègues</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

      
      




        </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>










  </body>
</html>

    

    </section>
</div>


@endsection