@extends('admin.layout.layout')

@section('content')



<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Horaires de travailles</h1>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

          </div>
          <div class="col-sm-6">
            <div class="breadcrumb float-sm-right">
            <div class="container" >
                                <div class="form-group">
                                <select class="form-control" id="employee-select" name="employe">
                                    <option disabled selected >choisissez un employé</option>
                                    @foreach ($employes as $service => $serviceEmployes)
                        <optgroup label="{{ $service }}" style="color : #68CBCC">
                            @foreach ($serviceEmployes as $employe)
                                <option value="{{ $employe->id }}">{{ $employe->nom }} - {{ $employe->prenom }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                                </select>
                                </div>
                                 </div>       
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
      
      

   events: events.map((event) => ({ // Use map to create event objects
      id : event.id,
      title: event.title,
      start: event.start,
      end: event.end,
      color: event.color,
      

    })), 


















          selectable: true,
          select: function(info) { 
      const start = info.startStr; // Access start date/time comme string
      const end = info.endStr;   // Access end date/time comme string

      // Access au employé id séléctioné 
      const employeeId = $('#employee-select').val(); 
  //console.log(employeeId);

      // afficher  modal
      $('#EventModal').modal('toggle');

      // preparer l'objet event avec start et end récupérer
      const event = {
        title: '', 
        start: start, 
        end: end,   
       employeeId: employeeId, 

      };

      // gérer modal et  enregister  event 
      $('#saveBtn').click(function() {
        // Update event object with title from modal
        event.title = $('#title').val();

       // console.log(employeeId);
        // envoyer event data vers controller en utilisant  AJAX
        $.ajax({
          url: "{{ route('admin.ajouter-horaires') }}",
          type: "POST",
          dataType: 'json',
          data: event ,
          //data: {  event: event  }, // Send the entire event object including employeeId 
          success: function(response) {

            // afficher event créer 
      calendar.addEvent({ // Use calendar instance to add event
       
        title: response.title,
        start: response.start,
        end: response.end,
        color: response.color,


      });
      
      // Clear modal input fields
      $('#title').val(''); // Reset title input
      $('#EventModal').modal('hide'); // fermer modal
                            
                            
                            
                            },
          error: function(error) {

            if (error.responseJSON.errors) {
              $('#titleError').html(error.responseJSON.errors.title);
            }
          },
                        });





                    });

        
        
        
        
        }, //end select function 







        editable: true, //permet de dropper les événements dans le calender

// pour modifier le remplacement ( editable: true,) coté serveur 
eventDrop: function(info) {
  const event = info.event; // Access au ervent droppé 
  const id = event.id;
  const start = moment(info.event.start).format('YYYY-MM-DD'); // récupérer le nouveau start de event 
  const end = moment(info.event.end).format('YYYY-MM-DD'); // récupérer le nouveau end de event
  //alert(event); // Inspect the 'info' object
  //console.log(start); // Inspect the 'info' object
  //console.log(end); // Inspect the 'info' object


  $.ajax({

    url: "{{ route('admin.update-horaires', '') }}"+'/'+ id, 
    type: "PATCH",
    dataType: 'json',
    data: { start: start, end: end }, // Use object destructuring
   //data: event ,
    success: function(response) {
      //console.log(info.event.backgroundColor);
      Swal.fire("Event Updated!");
        },
    error: function(error) {
      //console.log(id); 

      console.log(error);
    },
  });
},//end eventDrop

// faire le événement clickable pour le supprimer 
eventClick: function(info){

  var id = info.event.id;

  Swal.fire({
        title: "Are you sure?",
        text: "Vous ne pourrez pas revenir en arrière !",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Oui, supprime-le!"
    }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
      
        url: "{{ route('admin.delete-horaires', '') }}" + '/' + id,
        type: "DELETE",
        dataType: 'json',
        success: function(response) {
          // Check if info.calendar exists before accessing it
          
          info.event.remove(response); // pour supprimer dans le calendrier

        },
        error: function(error) {
         // console.log(error); 
          swal("Error!", "There was an error deleting the event.", "error");
        },
      });
    }
  });
},//end click function delete


    










        });


// pour annuler le probléme de selection dans calendrier
        $("#EventModal").on("hidden.bs.modal", function () {
                $('#saveBtn').unbind();
            });




        calendar.render()







        

        // afficher les event dans le calendrier pour chaque employé séléctionné 
  const employeeSelect = $('#employee-select'); 

  employeeSelect.change(function() {
    const employeeId = $(this).val();
    //console.log("Selected employee ID:", employeeId); /
    //alert( employeeId);

     // Clear existing events from the calendar
  calendar.removeAllEvents(); // supprimer  tout les  events dans  le calendrier


    $.ajaxSetup({
      headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
      }
    });


    $.ajax({
      url: "{{ route('admin.fetch-events') }}",
      method: 'GET',
      dataType: 'json',
      data: { employeeId: employeeId },
      success: function(eventsData) {
  

        for (const event of eventsData) {
      calendar.addEvent({
        title: event.title,
        start: event.start,
        end: event.end,
        color: event.color, 
        id: event.id, 

        // ... other event properties
      });
    }
 //console.log(eventsData);

        
      },
  error: function(error) {
    console.error('Error fetching events:', error);
  }
    });
  });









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
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">ajouter horaire</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <input type="text" class="form-control" id="title">
          <span id="titleError" class="text-danger"></span>
        </div>
      <div class="modal-footer">
        <button type="button"   id="saveBtn"  class="btn btn-primary">ajouter horaire</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">annuler</button>
      </div>
    </div>
  </div>
</div>










  </body>
</html>

    

    </section>
</div>


@endsection