
  
$('.select2').select2();
$('[data-mask]').inputmask();

$('#selDisapprove').select2({
   placeholder: "Please select a reason",
});
 
//Date range picker
var startDate = "";
var endDate = "";
var startDate1 = "";
var endDate1 = "";
var endDate = "";
var startDateL = "";
var endDateL = "";

$('#daterangeLeave').daterangepicker({
   showDropdowns: true,
}).on('apply.daterangepicker', function (e, picker) {
     startDateL = picker.startDate.format('YYYY-MM-DD');
     endDateL= picker.endDate.format('YYYY-MM-DD');
   //console.log(startDate);
  // console.log(endDate);
   
})
$('#daterange').daterangepicker({
   showDropdowns: true,
}).on('apply.daterangepicker', function (e, picker) {
     startDate = picker.startDate.format('YYYY-MM-DD');
     endDate = picker.endDate.format('YYYY-MM-DD');
   //console.log(startDate);
  // console.log(endDate);
   
})
$('#daterange1').daterangepicker({
   showDropdowns: true,
}).on('apply.daterangepicker', function (e, picker) {
     startDate1 = picker.startDate.format('YYYY-MM-DD');
     endDate1 = picker.endDate.format('YYYY-MM-DD');
   //console.log(startDate);
  // console.log(endDate);
   
})

//datatable
 var table =initDatatable("#tblApplicant");
  //initDatatableNormal("#tblAppNameQ");
 /*
 $("#tblApplicant").DataTable({
  'columnDefs': [
    {
       'targets': 0,
       'checkboxes': {
          'selectRow': true
       }
    }
 ],
 'select': {
    'style': 'multi'
 },
 "responsive": true,
 "order": [[ 1, "asc" ]],
 "autoWidth": false
});
*/



      function restartDatatable(tblname){
         $(tblname).DataTable().destroy();
         }


      function initDatatable(tblname){
         table =  $(tblname).DataTable({
          'columnDefs': [
            {
               'targets': 0,
               'checkboxes': {
                  'selectRow': true
               }
            }
         ],
         'select': {
            style: 'multi'
         },
         dom: 'lBfrtip',
         "buttons": [
            { 
               extend: 'colvis', 
               text: '<i class="fa fa-filter"></i> Columns',
               className: 'btn btn-light'
            },
            { 
               extend: 'print', 
               text: '<i class="fa fa-print"></i> Print',
               className: 'btn btn-light',
               title: '',
               exportOptions: {
                  columns: ':visible'
              }
            },
           ],
        "responsive": true,
        "order": [[ 1, "asc" ]],
        "autoWidth": false
        });
         
      }

      function initDatatableNormal(tblname){
         table =  $(tblname).DataTable({
        "responsive": true,
        "searchable":false,
        "autoWidth": false,
        dom: 'lBfrtip',
        "buttons": [
           { 
              extend: 'colvis', 
              text: '<i class="fa fa-filter"></i> Columns',
              className: 'btn btn-light'
           },
           { 
              extend: 'print', 
              text: '<i class="fa fa-print"></i> Print',
              className: 'btn btn-light',
              title: '',
              exportOptions: {
                 columns: ':visible'
             }
           },
          ]
        });
         
      }
    
    
    function showAlert(icon, title, content){
      Swal.fire({
      icon: icon,
      title: title,
      text: content,
      confirmButtonText: 'CONTINUE',
      allowEscapeKey: false,
      allowOutsideClick: false,
    }).then((result) => {
    
      if (result.isConfirmed) {
        if(icon=='success')
          location.reload(true);
    
    
      }
    })
    
    
    } 
    function showLoading(title){
		//sweet modal success
		let timerInterval
		Swal.fire({
		allowEscapeKey: false,
		allowOutsideClick: false,
		title: title,
		html: 'It will take shortly. Please wait',
		onBeforeOpen: () => {
		Swal.showLoading()
		timerInterval = setInterval(() => {
		const content = Swal.getContent()
		if (content) {
		const b = content.querySelector('b')
		if (b) {
		b.textContent = Swal.getTimerLeft()
		}
		}
		}, 100)
		},
		onClose: () => {
		clearInterval(timerInterval)
		}
		}).then((result) => {

		if (result.dismiss === Swal.DismissReason.timer) {
		console.log('I was closed by the timer')

		}
		})
		} 
    //BADGE Qualification
    function setStatus(status,approval,qual_type){
    if(status=="")
    return '<span class="badge bg-default">NOT YET QUALIFIED</span>';
    if(status=="approved")
    return '<span class="badge bg-primary">APPROVED</span>';
    else if(status=="qualified"  && approval=="yes")
    return '<span class="badge bg-primary">APPROVED</span>';
    if(status=="qualified")
    return '<span class="badge bg-success">QUALIFIED</span><br/><i class="'+setTxtColor(qual_type)+'"> ' +qual_type+'</i>';
    if(status=="disqualified")
    return '<span class="badge bg-danger">DISQUALIFIED</span><br/><i class="small text-danger text-bold"> ' +qual_type+'</i>';
    if(status=="leave")
    return '<span class="badge bg-danger p-1">--- ON LEAVE ---</span><br/>';
    if(status=="ongoing")
    return '<span class="badge bg-success p-1">ON-GOING</span><br/>';
    if(status=="disqualified_")
    return '<span class="badge bg-danger p-1">DISQUALIFIED</span><br/>';
    if(status=="graduated")
    return '<span class="badge bg-success p-1">GRADUATED</span><br/>';
    if(status=="lapse LOA")
    return '<span class="badge bg-danger p-1">LAPSED LOA</span><br/>';   
    else return '';
    }
     
    
    function setStatusNotif(status){ 
    if(status=="qualify")
    return '<span class="badge bg-primary">QUALIFIED</span>';
     if(status=="disapprove")
    return '<span class="badge bg-danger">DISQUALIFIED</span>';
    if(status=="approve")
    return '<span class="badge bg-success">APPROVED</span><br/>'; 
      
    else return '';
    }
    
    function setBadgeStatScholar(status){ 
      if(status=="applied")
      return '<span class="badge bg-success">APPLIED</span>';
      else  return '<span class="badge bg-danger">NOT APPLIED</span>'; 
      }
    
    function setScholarStatus(status){ 
      if(status=="On-going" || status=="Ongoing" )
      return '<span class="badge bg-info">ON-GOING</span>';
       if(status=="Cut off")
      return '<span class="badge bg-danger">CUT-OFF</span>'; 
      else return '<span class="badge bg-warning">NOT SET</span>'; ;
      }
    
    function setAppointStatusNotif(status){ 
    if(status=="scheduled")
    return '<span class="badge bg-info">SCHEDULED</span>';
     if(status=="rescheduled")
    return '<span class="badge bg-secondary">RESCHEDULED</span>'; 
    else return '';
    }

    function setStatusType(type){
    if(type=="notification")
    return '<span class="badge bg-danger p-2"><i class="fa fa-bell mr-2"></i> NOTIFICATION </span>';
    if(type=="sms")
    return '<span class="badge bg-info p-2"><i class="fa fa-paper-plane mr-2"></i> SMS </span>';
    if(type=="email")
    return '<span class="badge bg-warning p-2"><i class="fa fa-envelope mr-2"></i> EMAIL </span>';
   
      
    else return '';
    }

    function setTxtColor(qual_type){
       var color="";
      if(qual_type=="for requirements submission") color = 'small text-success text-bold';
      else if(qual_type=="for re-evaluation") color = 'small text-warning text-bold';
      else color = 'small text-warning text-bold';
      return color;
    }


 //check ALL
  $(document).on('change', '#chkReqAll',function(){
   var status = $(this).is(":checked") ? true : false;
   $(".form-check-input").prop("checked",status);
 }); 

 //uncheck CHECK ALL if individual
 $(document).on('change', 'input[name=chkReq]',function(){
   $("#chkReqAll").prop("checked",false);
 }); 
 
 $(document).on('click', '#btnLogout',function(){
   Swal.fire({
      title: 'Are you sure you want to logout?',
      text:  'This will exit you in the admin dashboard.',
      icon: 'question',
      showCancelButton: true,
      }).then((result) => {
      if (result.isConfirmed) {
      
         window.location.replace("php_operation/logout.php");
    
      }
      });
   
 }); 
 