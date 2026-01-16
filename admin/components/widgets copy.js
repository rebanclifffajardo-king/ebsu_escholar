
  
$('.select2').select2();
//Date range picker

$('#daterange').daterangepicker().on('apply.daterangepicker', function (e, picker) {
   var startDate = picker.startDate.format('YYYY-MM-DD');
   var endDate = picker.endDate.format('YYYY-MM-DD');
   console.log(startDate);
   console.log(endDate);
})

//datatable
 var table =initDatatable("#tblApplicant");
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
            'style': 'multi'
         },
         "buttons": [
             { extend: 'colvis', className: 'btn-success' }
             /*
             { extend: 'pdf', className: 'btn-secondary' },
             { extend: 'print', className: 'btn-warning' },
             { extend: 'excel', className: 'btn-danger' },
             */
            ],
        "responsive": true,
        "order": [[ 1, "asc" ]],
        "autoWidth": false
        }).buttons().container().appendTo(tblname+'_wrapper .col-md-6:eq(0)');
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
    //BADGE Qualification
    function setStatus(status,approval,qual_type){
    if(status=="")
    return '<span class="badge bg-default">NOT YET QUALIFIED</span>';
    if(status=="qualified"  && approval=="yes")
    return '<span class="badge bg-success">APPROVED</span>';
    if(status=="qualified")
    return '<span class="badge bg-primary">QUALIFIED</span><br/><i class="small text-success">'+qual_type+'</i>';
    if(status=="disqualified")
    return '<span class="badge bg-danger">DISQUALIFIED</span>';
     
    else return '';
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