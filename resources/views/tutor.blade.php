
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
    <head>
        <meta charset="utf-8"/>

		{{-- Title Section --}}
        <title>{{ config('app.name') }} @yield('title', $page_title ?? '')</title>

        {{-- Meta Data --}}
        <meta name="description" content="@yield('page_description', $page_description ?? '')"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

        {{-- Favicon --}}
        <!-- <link rel="shortcut icon" href="{{ asset('media/logos/favicon.ico') }}" /> -->
		<link rel="shortcut icon" href="{{ asset('img/crop-logo.png') }}" /> 

		{{-- Fonts --}}
        {{ Metronic::getGoogleFontsInclude() }}

        {{-- Global Theme Styles (used by all pages) --}}
        @foreach(config('layout.resources.css') as $style)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach

        {{-- Layout Themes (used by all pages) --}}
        @foreach (Metronic::initThemes() as $theme)
            <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}" rel="stylesheet" type="text/css"/>
        @endforeach

        {{-- Includable CSS --}}
        @yield('styles')
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Login-->
			<div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white" id="kt_login">
				<!--begin::Aside-->
				<div class="login-aside d-flex flex-column flex-row-auto" style="background-color: #fff; border-right:1px solid #efefef;">
					<!--begin::Aside Top-->
					<div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">

						<a href="#" class="text-center mb-10" style="margin:0 20px;">
							<img src="{{ asset('img/habibiotravel.jpeg') }}" class="max-h-70px" alt="" />
						</a>


						<!--begin::Aside header-->
						<!--
						<a href="#" class="text-center mb-10">
							<img src="{{ asset('media/logos/logo-letter-1.png') }}" class="max-h-70px" alt="" />
						</a>
						-->
						<!--end::Aside header-->
						<!--begin::Aside title-->
						<!--
						<h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #986923;">HabibiTravel
						<br />with great build tools</h3>
						-->
						<!--end::Aside title-->




					</div>
					<!--end::Aside Top-->
					<!--begin::Aside Bottom-->
					<div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center" style="background-image: url(assets/media/svg/illustrations/login-visual-1.svg)"></div>
					<!--end::Aside Bottom-->
				</div>
				<!--begin::Aside-->
				<!--begin::Content-->
				<div class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
					<!--begin::Content body-->
					<div class="d-flex flex-column-fluid flex-center">
						<!--begin::Signin-->
						<div class="login-form login-signin">
                          <h2>CARA MENGIRIM PAKET MENGGUANAKAN JASTIP HABIBI</h2>
                          <div class="card card-xl-stretch mb-5 mb-xl-8">
   

    <!--begin::Body-->
    <div class="card-body ">
                              <!--begin::Item-->
            <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-7">
                <i class="ki-duotone ki-abstract-26 text-danger fs-1 me-5">
                    <span class="svg-icon svg-icon-danger svg-icon-2x m-2"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo8/dist/../src/media/svg/icons/Home/Box.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M4,7 L20,7 L20,19.5 C20,20.3284271 19.3284271,21 18.5,21 L5.5,21 C4.67157288,21 4,20.3284271 4,19.5 L4,7 Z M10,10 C9.44771525,10 9,10.4477153 9,11 C9,11.5522847 9.44771525,12 10,12 L14,12 C14.5522847,12 15,11.5522847 15,11 C15,10.4477153 14.5522847,10 14,10 L10,10 Z" fill="#000000"/>
                            <rect fill="#000000" opacity="0.3" x="2" y="3" width="20" height="4" rx="1"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                </i>
                <!--begin::Title-->
                <div class="flex-grow-1 me-2">
                    <a href="#" class="fw-bold text-gray-800 text-hover-primary fs-6">Rebrand strategy planning</a>
                    
                    <span class="text-muted fw-semibold d-block">Due in 5 Days</span>
                </div>
                <!--end::Title-->

                <!--begin::Lable-->
                <span class="fw-bold text-danger py-1">STEP 1</span>
                <!--end::Lable-->
            </div>
            <!--end::Item-->
                    <!--begin::Item-->
            
    </div>
    <!--end::Body-->
</div>

						</div>
						<!--end::Signin-->
						
					</div>
					<!--end::Content body-->
					<!--begin::Content footer-->
					<div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
						<div class="text-dark-50 font-size-lg font-weight-bolder mr-10">
							<span class="mr-1">@2020</span>
							<a href="#" target="_blank" class="text-dark-75 text-hover-primary">HabibiTravel</a>
						</div>
						<!-- <a href="#" class="text-primary font-weight-bolder font-size-lg">Terms</a>
						<a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Plans</a>
						<a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Contact Us</a> -->
					</div>
					<!--end::Content footer-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Login-->
		</div>
        <!--end::Main-->





        <!-- Modal-->
        <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Preview</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div id="image-place"></div>

                    </div>
                </div>
            </div>
        </div>


		
        

		<script>var HOST_URL = "{{ route('quick-search') }}";</script>

        {{-- Global Config (global config for global JS scripts) --}}
        <script>
            var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) !!};
        </script>

        {{-- Global Theme JS Bundle (used by all pages)  --}}
        @foreach(config('layout.resources.js') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach

        {{-- Includable JS --}}
        @yield('scripts')



        <script>



            $('#btn-search').click(function() {

                var no = $('#no-resi').val();

                $('#list-status tbody').html('');

                $.getJSON( "{{ url("/") }}/order/get-status-by-resi/"+no, function( data ) {

                    var items = [];

                    $.each( data['data'], function( key, val ) {

						var image = val.foto;
                        if(image == null || image == '') {
                            image = '';
                        } else {
                            if(val.foto_url == null)
                                image = `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image}" height="100" /></div>`;
                            else
                                image =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto_url}\')"><img class="custom-img-thumbnail" src="${val.foto_url}" height="100" /></div>`;      
                        }

						var image2 = val.foto2;
                        if(image2 == null || image2 == '') {
                            image2 = '';
                        } else {
                            if(val.foto2_url == null)
                                image2 = `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image2}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image2}" height="100" /></div>`;
                            else
                                image2 =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto2_url}\')"><img class="custom-img-thumbnail" src="${val.foto2_url}" height="100" /></div>`;
                        }


                        var images = ``;
                        $.each( val.fotos, function( keyFoto, valFoto ) {
                            if(valFoto.foto_url == null)
                                images += `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${valFoto.foto}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${valFoto.foto}" height="100" /></div>`;
                            else
                                images +=`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${valFoto.foto_url}\')"><img class="custom-img-thumbnail" src="${valFoto.foto_url}" height="100" /></div>`;
                        })

                        items.push( "<tr><td>" + val.date +"</td><td>"+ val.status_name +"</td><td>"+ val.description + " "+image+" "+image2+" "+images+"</td><td>"+ val.name + "</td></tr>" );
                    });

                    $('#list-status tbody').html('').append(items);

                });








				// 1622552697485, 1622550086076

				/**
				* get by id with...
				*/
				$.getJSON( "{{ url("/") }}/order/get-by-resi-api/"+no, function( data ) {

					items = [];

					items.push( "<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>" );
					items.push( "<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] + "</strong><br/>"+data['data']['customer']['phone']+"</td></tr>" );
					items.push( "<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>" );
					items.push( "<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] + "</td></tr>" );
					
					items.push( "<tr><td>Berat</td><td>" + data['data']['weight_item'] + "</td></tr>" );
					items.push( "<tr><td>Volume</td><td>" + data['data']['weight_volume'] + "</td></tr>" );
					items.push( "<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] + "</td></tr>" );
					

						/**
						* Other fee
						*/
					
						$.each( data['data']['order_fees'], function( key, val ) {

							items.push( "<tr><td>- "+val.name+"</td><td>" + val.pivot.fee + "</td></tr>" );
							
						});
					

						/** End */

						items.push( "<tr><td>Total Harga</td><td><strong>" + data['data']['total_fee'] + "</strong></td></tr>" );
						items.push( "<tr><td>Deskripsi</td><td>" + data['data']['description'] + "</td></tr>" );
						items.push( "<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1? 'Udara': 'Laut') + "</td></tr>" );

						$.each( data['data']['order_cartons'], function( key, val ) {

							items.push( "<tr><td>Estimasi</td><td>" + val.date_estimation + "</td></tr>" );

						});


					$('#table-invoice tbody').html('').append(items);

					$('#span-info').html(`
						<div class="alert alert-custom alert-notice alert-light-primary fade show" role="alert">
							<div class="alert-icon"><i class="flaticon-warning"></i></div>
							<div class="alert-text">${data['data']['info']}</div>
							<div class="alert-close">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true"><i class="ki ki-close"></i></span>
								</button>
							</div>
						</div>
					`);


				});

            });

			function previewImage(image) {

				$('#imageModal').modal('show');
				$('#image-place').html('').append(`<img style="width:100%;" id="image" src="${image}">`);
			}


        </script>

<script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>


    <script>
    var video = document.createElement("video");
    var canvasElement = document.getElementById("canvas");
    var canvas = canvasElement.getContext("2d");
    var loadingMessage = document.getElementById("loadingMessage");
    var outputContainer = document.getElementById("output");
    var outputMessage = document.getElementById("outputMessage");
    var outputData = document.getElementById("outputData");
    var outputDatas = document.getElementById("no-resi");

    function drawLine(begin, end, color) {
      canvas.beginPath();
      canvas.moveTo(begin.x, begin.y);
      canvas.lineTo(end.x, end.y);
      canvas.lineWidth = 4;
      canvas.strokeStyle = color;
      canvas.stroke();
    }

    // Use facingMode: environment to attemt to get the front camera on phones
    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } }).then(function(stream) {
      video.srcObject = stream;
      video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen
      video.play();
      requestAnimationFrame(tick);
    });

    function tick() {
      loadingMessage.innerText = "⌛ Loading video..."
      if (video.readyState === video.HAVE_ENOUGH_DATA) {
        loadingMessage.hidden = true;
        canvasElement.hidden = false;
        outputContainer.hidden = false;

        canvasElement.height = 180;
        canvasElement.width = 320;
        canvas.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);
        var imageData = canvas.getImageData(0, 0, canvasElement.width, canvasElement.height);
        var code = jsQR(imageData.data, imageData.width, imageData.height, {
          inversionAttempts: "dontInvert",
        });
        if (code) {
          drawLine(code.location.topLeftCorner, code.location.topRightCorner, "#FF3B58");
          drawLine(code.location.topRightCorner, code.location.bottomRightCorner, "#FF3B58");
          drawLine(code.location.bottomRightCorner, code.location.bottomLeftCorner, "#FF3B58");
          drawLine(code.location.bottomLeftCorner, code.location.topLeftCorner, "#FF3B58");
          outputMessage.hidden = true;
          outputData.parentElement.hidden = false;
          outputData.innerText = code.data;
          outputDatas.value = code.data;
        } else {
          outputMessage.hidden = false;
          outputData.parentElement.hidden = true;
        }
      }
      requestAnimationFrame(tick);
    }
  </script>
	</body>
	<!--end::Body-->
</html>