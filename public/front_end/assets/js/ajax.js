// $( function() {
//      $( "#slider-range" ).slider({
//        range: true,
//        min: 0,
//        max: 700,
//        values: [ 0, 3000 ],
//        slide: function( event, ui ) {
//          $( "#ammount_start" ).val( ui.values[ 0 ] );
//          $( "#ammount_end" ).val(ui.values[ 1 ] );
//          var ammount_start = $('#ammount_start').val();
//          var ammount_end = $('#ammount_end').val();
//        $.ajax({
//                  type: 'POST',
//                  url: '/product-price-range',
//                  data: {
//                      "_token": "{{ csrf_token() }}",
//                      "ammount_start": ammount_start,
//                      "ammount_end": ammount_end
//                  },
//                  success: function(data) {
                
//                      // console.log(data);
//                      $("#productlist").html('hi');
                    
//                  }
//              })
//        }
//      });
  
//    } );