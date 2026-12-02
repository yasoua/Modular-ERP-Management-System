@extends('layout.master')

@push('plugin-styles')
  <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
{{--  <link rel="stylesheet" type="text/css" href="{{ asset('css/print.css') }}" media="print">--}}

@endpush

@section('content')

    <div class="row">

        <div class="col-md-12 grid-margin stretch-card">
            <div class="card" id="htmlContent">

                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center">

                        <img class="wd-50 ht-50 rounded-circle d-flex justify-content-center" src="{{ public_path('assets/images/church_logo_min.png') }}" alt="profile">
                    </div>
                    <h5 class="card-title fs-4 d-flex justify-content-center">شهادة العماذ</h5>

                    <div class="">
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">اسم المعتمد:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->approver_name}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الاب والجد:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->father_and_grand}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الام والجد:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->mother_and_grand}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">اسم العائلة:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->family_name}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">تاريخ الولادة:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->birth_date}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">تاريخ العماذ:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->approver_date}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">اسم الاشبين:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->bestman_name}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">اسم الكاهن:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->Priests_name}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الكنيسة:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->church}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الموبايل:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->phone}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">البريد الالكتروني:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->email}}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="exampleInputUsername2" class="col-sm-3 col-form-label">الملاحضات:</label>
                            <div class="col-sm-9">
                                <div class="py-2">{{$approver->notes}}</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-start align-items-center flex-wrap grid-margin">

                            <div class="d-flex align-items-end flex-wrap text-nowrap">

                                <a {{--onclick="window.print()"--}} href="{{ route('approver.Print', $approver->id) }}" class="btn btn-outline-primary print btn-icon-text me-2 mb-2 mb-md-0">
                                    <i class="btn-icon-prepend" data-feather="printer"></i>
                                    طباعة
                                </a>
                                <a href="{{ route('approver.generatePDF', $approver->id) }}" id="generate_PDF" type="button" class="btn btn-primary btn-icon-text mb-2 mb-md-0">
                                    <i class="btn-icon-prepend" data-feather="download-cloud"></i>
                                    تحميل
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>




@endsection

@push('plugin-scripts')
  <script src="{{ asset('assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>


@endpush

@push('custom-scripts')
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  <!-- sweet alert -->
  <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>
  <!-- iconify -->
  <script src="{{ asset('assets/js/iconify.min.js') }}"></script>

  <script>
      function swalMessage (ntficon,messagetoshow) // used to show the notification messages --- "ntficon" receives the icon that needed to show with the message --- "messagetoshow" receives the message itself.
      {
          Swal.fire({
              icon: ntficon,
              text: messagetoshow,
              toast: true,
              position: 'top-end',
              timer: 3000,
              timerProgressBar: true,
              showConfirmButton: false,
              customClass: {
                  confirmButton: 'btn btn-primary',
              },
              showClass: {
                  popup: 'swal2-noanimation',
                  backdrop: 'swal2-noanimation'
              },

          })
      }

      @if(session()->has('flash_icon') && session()->has('flash_message'))
      swalMessage("{{ session('flash_icon') }}", "{{ session('flash_message') }}");
      {{ session()->forget('flash_icon') }}
      {{ session()->forget('flash_message') }}
      @endif

  </script>

  @if(session()->get('errors'))
      swalMessage("error", "Error Occured");
  @endif
{{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>--}}

{{--
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
--}}
{{--  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>--}}
  {{--<script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf-html2canvas@latest/dist/jspdf-html2canvas.min.js"></script>
--}}
 {{-- <script>
      document.getElementById("generate_PDF").addEventListener("click", function () {
          // Capture the HTML content as an image using html2canvas
          html2canvas(document.getElementById("htmlContent")).then(function (canvas) {
              // Create a new jsPDF instance
              var doc = new jsPDF();

              // Add the captured image (HTML content) to the PDF
              var imgData = canvas.toDataURL("image/jpeg");
              doc.addImage(imgData, "JPEG", 10, 10);

              // Save the PDF with a filename
              doc.save("generated.pdf");
          });
      });
  </script>--}}

    <script>
        let btn = document.getElementById('generate_PDF');
        let page = document.getElementById('htmlContent');

        btn.addEventListener('click', function(){
            html2PDF(page, {
                jsPDF: {
                    format: 'a4',
                },
                /*imageType: 'image/jpeg',
                output: './pdf/generate.pdf'*/
                html2canvas: {
                    scrollX: 0,
                    scrollY: -window.scrollY,
                },
            });
        });


    </script>

  <script>

      const print = document.querySelector(".print")
        $(print).click(function () {

            console.log(a.attr("href").open())

            //window.document.close();
            //window.close();
        })
      /*print.addEventListener("click",async function() {
          // Get the <body> element
          const htmlContent = document.querySelector("#htmlContent")
          //var bodyElement =await document.body;

          // Create a new window for printing
          //var printWindow = window.open('', '', 'width=600,height=600');

          // Write the body content to the new window
          //window.document.write('<html><head><title>Print</title></head><body>');
          window.document.url = "{{route('approver.Print', $approver->id)}}";
          //window.document.write(htmlContent.innerHTML);
          //window.document.write('</body></html>');

          // Close the new window after printing
          window.document.close();
          window.print();
          window.close();
      });*/
     /* $(print).click(function (){
          $(htmlContent).print();
      })*/
      /*function PrintElem(elm)
      {
          window.open('', 'PRINT', 'height=400,width=600');

          window.document.write('<html><head><title></title>');
          window.document.write('</head><body >');
          window.document.write('<h1>' + document.title  + '</h1>');
          window.document.write(document.getElementById(elm));
          window.document.write('</body></html>');

          window.document.close(); // necessary for IE >= 10
          window.focus(); // necessary for IE >= 10*!/

          window.print();
          window.close();

          return true;
      }

      print.addEventListener('click', PrintElem(htmlContent))*/

      /*print.addEventListener('click', function (){
          /!*const htmlContent = document.querySelector("#htmlContent")
          window.addEventListener('select', function (){
              window.innerHeight = 100;
              window.innerWidth = 100;
          })*!/
          //$().printElement();
          /!*$("#htmlContent").click(function(){
              window.;
              window.innerWidth;*!/
              //const mywind = window.open('', '', 'height=1000,width=1000');
          var mywindow = window/!*.open('', 'PRINT', 'height=400,width=600')*!/;
          window.document.url = "{{route('approver.generatePDF', $approver->id)}}";
          //xmywindow.screen.width = 100;
          window.print();
              //return false;
          //});
          //window.print();
      })
*/

  </script>


@endpush


