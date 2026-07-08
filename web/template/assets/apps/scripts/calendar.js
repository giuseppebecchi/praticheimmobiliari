var AppCalendar = function() {

    return {
        //main function to initiate the module
        init: function() {
            this.initCalendar();
        },

        initCalendar: function() {

            if (!jQuery().fullCalendar) {
                return;
            }

            var date = new Date();
            var d = date.getDate();
            var m = date.getMonth();
            var y = date.getFullYear();


            var currentMousePos = {
                x: -1,
                y: -1
            };
            jQuery(document).on("mousemove", function (event) {
                currentMousePos.x = event.pageX;
                currentMousePos.y = event.pageY;
            });



            function isElemOverDiv() {
                return false;

                var trashEl = jQuery('#trash');

                var ofs = trashEl.offset();

                var x1 = ofs.left;
                var x2 = ofs.left + trashEl.outerWidth(true);
                var y1 = ofs.top;
                var y2 = ofs.top + trashEl.outerHeight(true);

                if (currentMousePos.x >= x1 && currentMousePos.x <= x2 &&
                    currentMousePos.y >= y1 && currentMousePos.y <= y2) {
                    return true;
                }
                return false;
            }



            var zone = "01:00";

            var h = {};

            if (App.isRTL()) {
                if ($('#calendar').parents(".portlet").width() <= 720) {
                    $('#calendar').addClass("mobile");
                    h = {
                        right: 'title, prev, next',
                        center: '',
                        left: 'agendaDay, agendaWeek, month, today'
                    };
                } else {
                    $('#calendar').removeClass("mobile");
                    h = {
                        right: 'title',
                        center: '',
                        left: 'agendaDay, agendaWeek, month, today, prev,next'
                    };
                }
            } else {
                if ($('#calendar').parents(".portlet").width() <= 720) {
                    $('#calendar').addClass("mobile");
                    h = {
                        left: 'title, prev, next',
                        center: '',
                        right: 'today,month,agendaWeek,agendaDay'
                    };
                } else {
                    $('#calendar').removeClass("mobile");
                    h = {
                        left: 'title',
                        center: '',
                        right: 'prev,next,today,month,agendaWeek,agendaDay'
                    };
                }
            }

            var initDrag = function(el) {
                // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
                // it doesn't need to have a start or end
                var eventObject = {
                    title: $.trim(el.text()), // use the element's text as the event title
                    newEvent: true
                };
                // store the Event Object in the DOM element so we can get to it later
                el.data('eventObject', eventObject);
                // make the event draggable using jQuery UI
                el.draggable({
                    zIndex: 999,
                    revert: true, // will cause the event to go back to its
                    revertDuration: 0 //  original position after the drag
                });
            };

            var addEvent = function(title) {
                title = title.length === 0 ? "Untitled Event" : title;
                var html = $('<div class="external-event label label-default">' + title + '</div>');
                jQuery('#event_box').append(html);
                initDrag(html);
            };

            $('#external-events div.external-event').each(function() {
                initDrag($(this));
            });

            $('#event_add').unbind('click').click(function() {
                var title = $('#event_title').val();
                addEvent(title);
            });

            //predefined events
            $('#event_box').html("");


            $('#saveButton').click(function (events) {

                var title = $('#title').val();
                var startDate = $('#startDate').val();
                console.log("Nuovo Evento");
                console.log('title',title);
                //console.log('allDay',allDay);
                console.log('startdate',startDate);

                $.ajax({
                    url: './processCalendar.php',
                    data: 'type=new&title='+title+'&startdate='+startDate+'&zone='+zone,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response){
                        console.log(response);


                        console.log(response.newEvent.title);
                        $('#calendar').fullCalendar('renderEvent', response.newEvent, true);
                        $('#createEventModal').modal('hide');

                    },
                    error: function(e){
                        console.log(e.responseText);

                    }
                });

            });



            $('#calendar').fullCalendar('destroy'); // destroy the calendar
            $('#calendar').fullCalendar({ //re-initialize the calendar
                header: h,
                defaultView: 'month', // change default view with available options from http://arshaw.com/fullcalendar/docs/views/Available_Views/
                slotMinutes: 30,
                editable: true,
                droppable: true, // this allows things to be dropped onto the calendar !!!
                events:'./processCalendar.php?type=fetch',

                dayClick: function(date, jsEvent, calEvent) {
                    console.log("Click on empty date", date);

                    $('#startDateLabel').html(date.format("DD/MM/YYYY @ HH:mm:SS"));
                    $('#startDate').val(date.format("YYYY-MM-DD[T]HH:mm:SS"));
                    $('#title').val('');
                    $('#createEventModal').modal();



                },

                eventDrop: function(event, delta, revertFunc) {
                    console.log("eventDrop-end");
                    console.log(event);
                    var title = event.title;
                    var start = event.start.format();
                    var end = (event.end == null) ? start : event.end.format();
                    $.ajax({
                        url: './processCalendar.php',
                        data: 'type=resetdate&title='+title+'&start='+start+'&end='+end+'&eventid='+event.id,
                        type: 'POST',
                        dataType: 'json',
                        success: function(response){
                            console.log("update",response);
                            if(response.status != 'success')
                                revertFunc();
                        },
                        error: function(e){
                            revertFunc();
                            alert('Error processing your request: '+e.responseText);
                        }
                    });
                },



                drop: function(date, allDay) { // this function is called when something is dropped
                   //console.log("drop-end");
                   //console.log(allDay);

                    // retrieve the dropped element's stored Event Object
                    var originalEventObject = $(this).data('eventObject');
                    // we need to copy it, so that multiple events don't have a reference to the same object
                    var copiedEventObject = $.extend({}, originalEventObject);


                    // assign it the date that was reported
                    copiedEventObject.start = date;
                    copiedEventObject.allDay = allDay;
                    copiedEventObject.className = $(this).attr("data-class");

                   if(originalEventObject){
                       console.log("Nuovo Evento");
                       console.log('title',copiedEventObject.title);
                       console.log('allDay',allDay);
                       console.log('startdate',copiedEventObject.start.format("YYYY-MM-DD[T]HH:mm:SS"));

                       $.ajax({
                           url: './processCalendar.php',
                           data: 'type=new&title='+copiedEventObject.title+'&startdate='+copiedEventObject.start.format("YYYY-MM-DD[T]HH:mm:SS")+'&zone='+zone,
                           type: 'POST',
                           dataType: 'json',
                           success: function(response){
                               console.log(response);


                               console.log(response.newEvent.title);
                               $('#calendar').fullCalendar('renderEvent', response.newEvent, true);

                           },
                           error: function(e){
                               console.log(e.responseText);

                           }
                       });


                   } else {

                       console.log("Evento spostato");

                   }






                   // render the event on the calendar
                    // the last `true` argument determines if the event "sticks" (http://arshaw.com/fullcalendar/docs/event_rendering/renderEvent/)


                    $(this).remove();

                },
                eventClick: function(event, jsEvent, view) {
                    //console.log(event.id);
                   /* var title = prompt('Event Title:', event.title, { buttons: { Ok: true, Cancel: false} });
                    if (title){
                        event.title = title;
                        console.log('type=changetitle&title='+title+'&eventid='+event.id);
                        $.ajax({
                            url: './processCalendar.php',
                            data: 'type=changetitle&title='+title+'&eventid='+event.id,
                            type: 'POST',
                            dataType: 'json',
                            success: function(response){
                                if(response.status == 'success')
                                    $('#calendar').fullCalendar('updateEvent',event);
                            },
                            error: function(e){
                                alert('Error processing your request: '+e.responseText);
                            }
                        });
                    }*/

                    $('#modalTitle').html(event.title);
                    $('#modalBody').html(event.description);
                    $('#ModalId').html(event.id);
                    $('#ModalTitleEdit').val(event.title);
                    $('#fullCalModal').modal();

                    $('#modalBodyEdit').hide();
                    $('.Edit').show();
                    $('.Remove').show();
                    $('.Save').hide();

                    $('.Remove').click(function (events) {

                        console.log("Removing ID",event.id);
                        $.ajax({
                            url: './processCalendar.php',
                            data: 'type=remove&eventid='+event.id,
                            type: 'POST',
                            dataType: 'json',
                            success: function(response){
                                console.log(response);
                                if(response.status == 'success'){
                                    $('#calendar').fullCalendar('removeEvents',event.id);
                                    $('#fullCalModal').modal('hide');
                                }
                            },
                            error: function(e){
                                alert('Error processing your request: '+e.responseText);
                            }
                        });

                    });

                    $('.Save').click(function (events) {

                        console.log("Updating ID",event.id);
                        event.title = $('#ModalTitleEdit').val();
                        console.log("New title",event.title);

                        $.ajax({
                            url: './processCalendar.php',
                            data: 'type=changetitle&title='+event.title+'&eventid='+event.id,
                            type: 'POST',
                            dataType: 'json',
                            success: function(response){
                                console.log(response);
                                if(response.status == 'success'){

                                    $('#calendar').fullCalendar('updateEvent', event);
                                    $('#fullCalModal').modal('hide');
                                }
                            },
                            error: function(e){
                                alert('Error processing your request: '+e.responseText);
                            }
                        });

                    });

                    $('.Edit').click(function (events) {

                        $('#modalBodyEdit').show();
                        $('.Edit').hide();
                        $('.Remove').hide();
                        $('.Save').show();

                        console.log("Preparing edit for ID",event.id);
                    });

                },
                eventResize: function(event, delta, revertFunc) {
                    console.log(event);
                    var title = event.title;
                    var end = event.end.format();
                    var start = event.start.format();
                    $.ajax({
                        url: './processCalendar.php',
                        data: 'type=resetdate&title='+title+'&start='+start+'&end='+end+'&eventid='+event.id,
                        type: 'POST',
                        dataType: 'json',
                        success: function(response){
                            if(response.status != 'success')
                                revertFunc();
                        },
                        error: function(e){
                            revertFunc();
                            alert('Error processing your request: '+e.responseText);
                        }
                    });
                },
                eventDragStop: function (event, jsEvent, ui, view) {
                    if (isElemOverDiv()) {
                       // var con = confirm('Are you sure to delete this event permanently?');
                        //if(con == true) {
                            $.ajax({
                                url: './processCalendar.php',
                                data: 'type=remove&eventid='+event.id,
                                type: 'POST',
                                dataType: 'json',
                                success: function(response){
                                    console.log(response);
                                    if(response.status == 'success'){
                                        $('#calendar').fullCalendar('removeEvents',event.id);
                                    }
                                },
                                error: function(e){
                                    alert('Error processing your request: '+e.responseText);
                                }
                            });
                        //}
                    }
                }


            });

        }

    };

}();

jQuery(document).ready(function() {    
   AppCalendar.init(); 
});