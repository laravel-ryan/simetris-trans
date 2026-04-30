$(document).ready(function() {
  
  if (!Date.now)
      Date.now = function() { return new Date().getTime(); }
  
  // custom zabuto calendar
  var events_array = [{
    "id": "2014-12-01-0",
    "date": "2014-12-01",
    "title": "LOCAL DATA #1",
    "type": "meeting"
  }, {
    "id": "2014-12-23-1",
    "date": "2014-12-23",
    "title": "LOCAL DATA #2",
    "type": "interview"
  }, {
    "id": "2014-12-03-2",
    "date": "2014-12-03",
    "title": "LOCAL DATA #3",
    "type": "meeting"
  }, {
    "id": "2015-01-02-1",
    "date": "2015-01-02",
    "title": "LOCAL DATA #4",
    "type": "appointment",
    "disabled": true
  }, {
    "id": "2014-12-20-3",
    "date": "2014-12-20",
    "title": "LOCAL DATA #5",
    "type": "interview"
  }];
  
  $("#my-custom-calendar").zabuto_calendar({
    language: "fr",
    // year: 2015,
    // month: 1,
    // show_previous: false,
    // show_next: 2,
    // show_today: true,
    // show_days: true,
    // weekstartson: 0,
    // nav_icon: {
    //   prev: '<i class="fa fa-chevron-circle-left"></i>',
    //   next: '<i class="fa fa-chevron-circle-right"></i>'
    // },
    callbacks: {
      on_cell_double_clicked: function() {
        return cellDoubleClicked(this);
      },
      on_cell_clicked: function() {
        return cellClicked(this);
      },
      on_nav_clicked: function() {
        return navClicked(this);
      },
      on_event_clicked: function() {
        return eventClicked(this);
      }
    },
    events: {
      local: events_array,
      ajax: {
        url: "/assets/plugin/zabuto/examples/show_data.php?action=1"
      }
    },
    legend: [
      {type: "text", label: " ", badge: "Ã©vÃ©nement", classname: "event"},
      {type: "text", label: " ", badge: "rendez-vous", classname: "event appointment-event"},
      {type: "text", label: " ", badge: "meeting", classname: "event meeting-event"},
      {type: "text", label: " ", badge: "entretien", classname: "event interview-event"},
      {type: "text", label: " ", badge: "rappel", classname: "event reminder-event"}
    ]
  });
});

function cellDoubleClicked(cell_element) {
  // console.log($(cell_element).data("hasEvent"));
  var day_date = $(cell_element).data("date");
  openModal({date:day_date});
}

function cellClicked(cell_element) {
  // console.log($(cell_element).data("hasEvent"));
  if ($(cell_element).data("hasEvent")) {
    var day_date = $(cell_element).data("date");
    var day_events = $('#my-custom-calendar').zabuto_calendar('getEventsAt', day_date);
    $("#list-container").load( "assets/zabuto_block_events_list.php", { date:day_date, events:day_events }, function( response, status, xhr ) {
      if ( status == "error" ) {
        var msg = "Une erreur est survenue.";
        $("#flash-message div .alert .alert-message").html( "<b>"+msg+"</b><br>" + xhr.status + " " + xhr.statusText );
        $("#flash-message").show();
      }
    });
  }
}

function navClicked(nav_element) {
  // console.log('navClicked');
  // console.log($(nav_element).data("navigation") + ' > ' + $(nav_element).data("to").month + '/' + $(nav_element).data("to").year);
}

function eventClicked(event_element) {
  // console.log('eventClicked');
  var id = $(event_element).data("event_object").id;
  var title = $(event_element).data("event_object").title;
  var day_date = $(event_element).data("event_object").date;
  var type = $(event_element).data("event_object").type;
  openModal({date:day_date, id:id, title:title, type:type});
}

function openModal(data_options) {
  $("#modal-container").load( "assets/zabuto_modal_event_form.php", data_options, function( response, status, xhr ) {
    if ( status == "error" ) {
      var msg = "Une erreur est survenue.";
      $("#flash-message div .alert .alert-message").html( "<b>"+msg+"</b><br>" + xhr.status + " " + xhr.statusText );
      $("#flash-message").show();
    } else {
      $('#modal-add-event').modal('toggle');
    }
  });
}