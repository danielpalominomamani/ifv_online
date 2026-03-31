<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>.:: IFV ONLINE ::.</title>
    <link rel="icon"  href="{{ asset('template/assets/img/ifv-logo.ico') }}" sizes="32x32">
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
    <link href="{{ asset('template/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('template/assets/css/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('template/assets/css/structure.css') }}" rel="stylesheet" type="text/css" class="structure" />
    <link href="{{ asset('template/assets/css/authentication/form-2.css') }}" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <link rel="stylesheet" type="text/css" href="{{ asset('template/assets/css/forms/theme-checkbox-radio.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/assets/css/forms/switches.css') }}">
    <link href="{{ asset('template/plugins/animate/animate.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('template/plugins/sweetalerts/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('template/plugins/sweetalerts/sweetalert.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('template/assets/css/components/custom-sweetalert.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="{{ asset('template/css/estilo-login.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/css/estilo-footer.css') }}">
    <script src="{{ asset('template/plugins/sweetalerts/promise-polyfill.js') }}"></script>
    <script src="{{ asset('template/docs/js/jquery-3.2.1.min.js') }}"></script>
</head>
<style>
    .servicio1{
        border:none;
        grid-area:ser1;
        background:url('{{ asset("template/assets/img/pagos-gris.png") }}');
    }
    .servicio1:hover{
        background:url('{{ asset("template/assets/img/pagos-color.png") }}');
    }
    .servicio2{
        grid-area:ser2;
        background:url('{{ asset("template/assets/img/completar-FUT-gris.png") }}');
    }
    .servicio2:hover{
        background:url('{{ asset("template/assets/img/completar-FUT.png") }}');
    }
    .servicio3{
        grid-area:ser3;
        background:url('{{ asset("template/assets/img/envio-documentos gris.png") }}');
    }
    .servicio3:hover{
        background:url('{{ asset("template/assets/img/envio-documentos.png") }}');
    }
    .servicio4{
        grid-area:ser4;
        background:url('{{ asset("template/assets/img/uniformes-gris.png") }}');
    }
    .servicio4:hover{
        background:url('{{ asset("template/assets/img/uniformes.png") }}');
    }
    .servicio5{
        grid-area:ser5;
        background:url('{{ asset("template/assets/img/validar-documento-gris.png") }}');
    }
    .servicio5:hover{
        grid-area:ser5;
        background:url('{{ asset("template/assets/img/validar-documento.png") }}');
    }
    .servicio6{
        grid-area:ser6;
        background:url('{{ asset("template/assets/img/documentos-sunat-gris.png") }}');
    }
    .servicio6:hover{
        background:url('{{ asset("template/assets/img/documentos-sunat.png") }}');
    }
</style>
<body class="form">
    <div id="Modal_Full" class="modal fade bd-example-modal-xl left0" data-backdrop="static" data-keyboard="false" tabindex="-1" 
    role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <button class="btn_modal" data-dismiss="modal"></button>       
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            </div>
        </div>
    </div>

    <div class="form-container outer">
        <div class="form-form responsive2">
            <div class="form-form-wrap max max2">
                <img class="imgprin" src="{{ asset('template/assets/img/logo-ifv.png') }}">
                <img class="imgprin2" src="{{ asset('template/assets/img/imagen-ifv-online.png') }}">
            </div>
        </div>
        <div class="div-logo">
            <img class="imgprin responsive" src="{{ asset('template/assets/img/logo-ifv.png') }}">
            <img class="imgprin responsive1" src="{{ asset('template/assets/img/logo-blanco.png') }}">
            <div class="div-logo2">
                <img class="imgavatar responsive3" src="{{ asset('template/assets/img/avatar.png') }}">
                <img class="imgmenu responsive4" src="{{ asset('template/assets/img/menu.png') }}">
            </div>
        </div>
        <div class="form-form">
            <div class="form-form-wrap max2">
                <div class="form-container">
                    <div class="form-content">
                        <h1 class="titu1">Bienvenido a&nbsp;</h1><h1 class="titu3"> IFV ONLINE</h1>
                        <p class="titu2">Acceso exclusivo para colaboradores</p>
                        
                        <form class="text-left" id="frm_login" name="frm_login">
                            <div class="form">
                                <div id="username-field" class="field-wrapper input">
                                    <label class="color" for="username">&nbsp;</label>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <input id="Usuario" name="Usuario" type="text" class="form-control" placeholder="Correo" >
                                </div>

                                <div id="password-field" class="field-wrapper input mb-2">
                                    <div class="d-flex justify-content-between">
                                        <label class="color" for="password">&nbsp;</label>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                    <input id="Password" name="Password" type="password" class="form-control" placeholder="Contraseña">
                                </div>

                                <p class="signup-link"><a href="#">¿Olvidaste Tu Contraseña?</a></p>
                                <input type="checkbox" id="chk" name="chk" ><label class="texto negrita" for="chk">Recuérdame</label>

                                <div class="d-sm-flex justify-content-between">
                                    <div class="field-wrapper" >
                                        <center><span role="alert" id="resultado" style="color:red;"></span></center><br>
                                        <button type="button" class="btn btn-primary negrita" value="Login" name="login" onclick=Ingresar();>INGRESAR</button>
                                    </div>
                                </div>
                                <div class="div-cuadros">
                                    {{--<a class="" href="javascript:void(0);" id="dnivalidado" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" 
                                    Modal_UpdateFull="#"></a>

                                    <a class="" href="javascript:void(0);" id="dniinvalidado" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" 
                                    Modal_UpdateFull="#"></a>

                                    <a class="" href="javascript:void(0);" id="dniinvalidadodocsubidos" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" 
                                    Modal_UpdateFull="#"></a>--}}
                                    
                                    <a class="servicio1 img1" href="javascript:void(0);" id="modal_mostrar_horario" 
                                    title="Calendarización y Pagos" data-toggle="modal" data-target="#Modal_Full" 
                                    Modal_Full="{{ route('login.modal_horario') }}"></a>

                                    <a class="img1 servicio2" href="javascript:void(0);" title="Completar Fut" 
                                    data-toggle="modal" data-target="#Modal_Full" 
                                    Modal_Full="{{ route('login.modal_fut') }}"></a>

                                    <a class="img1 servicio3" href="javascript:void(0);" title="Envío de Documentos" 
                                    id="modal_envio_documento" 
                                    data-toggle="modal" data-target="#Modal_Full" Modal_Full="{{ route('') }}"></a>

                                    <a class="" href="javascript:void(0);" id="dniinvalidado_envio_documento" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" Modal_UpdateFull="#">
                                        invalido
                                    </a>
                                    
                                    {{--<a class="" href="javascript:void(0);" id="dnivalidadouniforme" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" 
                                    Modal_UpdateFull="#"></a>

                                    <a class="" href="javascript:void(0);" id="dniinvalidadouniforme" title="Editar" style="display:none" 
                                    data-toggle="modal" data-target="#Modal_UpdateFull" 
                                    Modal_UpdateFull="#"></a>--}}

                                    <a class="img1 servicio4" href="javascript:void(0);" id="modal_mostrar_uniforme" title="Uniformes Institucionales" 
                                    data-toggle="modal" data-target="#Modal_Full" 
                                    Modal_Full="#"></a>

                                    <a class="img1 servicio5" title="Validar Documento"></a>

                                    <a class="img1 servicio6" href="http://www.gllg.edu.pe/comprobantesSUNAT/" target="_blank" title="Documentos SUNAT"></a>
                                </div>
                            </div>
                        </form>
                    </div>                    
                </div>
            </div>
        </div>
    </div>

    <div class="footer-wrapper">
        <div class="footer-section f-section-1">
            <p class="">© 2023 Todos los derechos reservados. Global Leadership Group</p>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#Modal_Full").on("show.bs.modal", function(e) {
                var link = $(e.relatedTarget);
                $(this).find(".modal-content").load(link.attr("Modal_Full"));
            });
        });

        function Ingresar(){
            $(document)
            .ajaxStart(function() {
                $.blockUI({
                    message: '<svg> ... </svg>',
                    fadeIn: 800,
                    overlayCSS: {
                        backgroundColor: '#1b2024',
                        opacity: 0.8,
                        zIndex: 1200,
                        cursor: 'wait'
                    },
                    css: {
                        border: 0,
                        color: '#fff',
                        zIndex: 1201,
                        padding: 0,
                        backgroundColor: 'transparent'
                    }
                });
            })
            .ajaxStop(function() {
                $.blockUI({
                    message: '<svg> ... </svg>',
                    fadeIn: 800,
                    timeout: 100,
                    overlayCSS: {
                        backgroundColor: '#1b2024',
                        opacity: 0.8,
                        zIndex: 1200,
                        cursor: 'wait'
                    },
                    css: {
                        border: 0,
                        color: '#fff',
                        zIndex: 1201,
                        padding: 0,
                        backgroundColor: 'transparent'
                    }
                });
            });

            var url = "{{ route('login.iniciar_sesion') }}";
            var dataString = {
                'usuario': $('#Usuario').val(),
                'password': $('#Password').val()
            };

            $.ajax({
                url: url,
                data: dataString,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(resp){
                    location.href = "{{ route('home') }}";
                },
                error: function(xhr) {
                    let response = xhr.responseJSON;
                    swal({
                        title: response.message,
                        animation: false,
                        customClass: 'animated tada',
                        padding: '2em'
                    })
                }
            });
        }
    </script>
    <script src="{{ asset('template/assets/js/libs/jquery-3.1.1.min.js') }}"></script>
    <script src="{{ asset('template/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('template/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/assets/js/authentication/form-2.js') }}"></script>
    <script src="{{ asset('template/plugins/sweetalerts/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('template/plugins/sweetalerts/custom-sweetalert.js') }}"></script>
    <script src="{{ asset('template/plugins/blockui/jquery.blockUI.min.js') }}"></script>
    <script src="{{ asset('template/plugins/blockui/custom-blockui.js') }}"></script>
</body>
</html>