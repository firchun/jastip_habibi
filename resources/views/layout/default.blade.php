
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }} {{ Metronic::printClasses('html') }}>
    <head>
        <meta charset="utf-8"/>
 <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Title Section --}}
        <title>{{ config('app.name') }} @yield('title', $page_title ?? '')</title>

        {{-- Meta Data --}}
        <meta name="description" content="@yield('page_description', $page_description ?? '')"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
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

        <style>
            tr.redClass {
                background-color: #fbd3d7;
            }


            /**
             * Order
             */
            #box-price, .box-custom {
                padding: 10px;
                border: 1px solid #eae6e6;
                margin: 5px 0 15px;
                border-radius: 5px;
            }

            .item-unit-hidden {
                /* display: block; */
            }

            .item-unit-hidden.hidden {
                display: none;
            }
            
            .add-loading, .data-loading, .add-fee-loading, .add-save-loading, .add-price-loading, .add-customer-loading {
                visibility: hidden;
            }

            .add-loading.active, .data-loading.active, .add-fee-loading.active, .add-save-loading.active, .add-price-loading.active, .add-customer-loading.active {
                visibility: visible;
            }


            /** Enhanchemnt */

            .bg-danger .card-label {
                color: #ffffff !important;
            }

            .bg-danger .card-header {
                border-bottom: 1px solid #ebedf326;
            }

            .bg-danger .card-footer, .card.card-custom.bg-danger  > .card-footer {
                border-top: 1px solid #ebedf326;
                background-color: #ffffff !important;
            }



            #datatable-ajax {
                margin: 0 auto;
                width: 100%;
                clear: both;
                border-collapse: collapse;
                table-layout: fixed;
                word-wrap:break-word;
            }


            .brand {
                background-color: #ffffff !important;
            }

            .header-mobile {
                background-color: #ffffff !important;
            }

            .sticky-toolbar {
                display: none;
            }

            .modal-body {
                max-height: calc(100vh - 250px);
            }

        </style>

        {{-- Includable CSS --}}
        @yield('styles')
    </head>

    <body {{ Metronic::printAttrs('body') }} {{ Metronic::printClasses('body') }}>

        @if (config('layout.page-loader.type') != '')
            @include('layout.partials._page-loader')
        @endif

        @include('layout.base._layout')

        <!--<script>var HOST_URL = "{{ route('quick-search') }}";</script>-->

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
            /**
             * Datepicker
             */
            var KTBootstrapDatepicker = function () {

                var arrows;
                if (KTUtil.isRTL()) {
                    arrows = {
                        leftArrow: '<i class="la la-angle-right"></i>',
                        rightArrow: '<i class="la la-angle-left"></i>'
                    }
                } else {
                    arrows = {
                        leftArrow: '<i class="la la-angle-left"></i>',
                        rightArrow: '<i class="la la-angle-right"></i>'
                    }
                }

                // Private functions
                var demos = function () {
                    // minimum setup
                    // input group layout
                    $('#txt_date').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });

                    $('#txt_date_estimation').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });

                    $('#txt_date_delivery').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });

                    $('#txt_date_reached').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });

                    $('#txt_date_ready').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });

                    $('#filter_date').datepicker({
                        rtl: KTUtil.isRTL(),
                        todayHighlight: true,
                        orientation: "bottom left",
                        templates: arrows
                    });
                }

                return {
                    // public functions
                    init: function() {
                        demos();
                    }
                };
            }();

            jQuery(document).ready(function() {
                KTBootstrapDatepicker.init();
            });

            /** End... */



            function previewImage(image) {
                $('#imageModal').modal('show');
                $('#image-place').html('').append(`<img style="width:100%;" id="image" src="${image}">`);
                // $('#image-place').html('').append(`<img style="width:100%;" id="image" src="/dynamic-image/${image}">`);
            }
            
        </script>

    </body>
</html>

