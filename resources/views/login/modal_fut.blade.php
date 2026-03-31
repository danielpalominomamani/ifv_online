<style>
    .swal2-popup .swal2-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        background: #da0100;
        padding: 15px 50px;
        color: #767676;
    }
    .swal2-popup .swal2-styled.swal2-confirm {
        border: 0;
        border-radius: 0.25em;
        background: initial;
        background-color: #575857;
        color: #fff;
        font-size: 14px;
    }
    .swal2-popup {
        padding: 0 !important; 
    }
    .swal2-popup .swal2-actions {
        align-items: center;
        justify-content: center;
        margin: 0 !important; 
        padding: 15px 0 !important; 
    }
    .swal2-modal .swal2-title {
        color: #fff !important;
        font-size: 30px !important;
    }
    .swal2-popup {
        width: 24em;
    }
    #swal2-content{
        padding: 20px !important;
        color: #000 !important;
    }

    .swal2-header{
        display: flex;
        flex-direction: column;
        align-items: center;
        background: #2763f6;
        padding: 15px 50px;
        
        text-align:center;
    }
    .label{
        font-size: 22px !important;
        color: #fff !important;
    }
    .col-md-11{
        margin: 0 auto;
    }
    .form-control{
        height: calc(1.3em + 1.3rem + 10px) !important;
        font-size: 15px;
        padding: 0.5rem 1.25rem;
        text-align:center;
    }
    .botones{
        width: 100%;
        text-align: center;
        margin: 20px auto 5px;
    }
    .right{
    float:right;
    }
    .left{
        float:left;

    }
    .btn {
        margin: 0 25px;
        padding: 0.4375rem 2.50rem !important;
    }
    .btn-accept{
        background:#2763f6;
        color: #fff;
    }
    .btn-accept:hover{
        background:#7f95ca;
        color: #2763f6;
    }
    .btn-cancel{
        background:#7f838d;
        color: #fff;
    }
    .btn-cancel:hover{
        background: #cdcfd4;
        color: #454845;
    }
    @media (max-width: 768px) {
        .btn {
        margin: 0 25px;
        padding: 0.4375rem 1.6rem !important;
        }
    }
</style>

<form id="formulario_fut" method="POST" enctype="multipart/form-data" class="needs-validation">
    <div class="swal2-header" style="background: #2763f6;">
        <div class="col-md-11 row">
            <div class="col-md-12">
                <label class="label" style="color: #fff!important">Ingresa el código <br> de tu recibo de pago</label>
            </div>
        </div>  		                	        
    </div> 
    <div class="modal-body botones" style="max-height:450px; overflow:auto;">
        <div class="col-md-11 row">
            <div class="col-md-12">
                <input class="form-control" id="documento_fut" name="documento_fut" maxlength="8">
            </div>
        </div>  
        <div class="botones">
            <button class="btn btn-cancel left cerrar_consulta_horario" data-dismiss="modal" aria-label="Close"> 
                CERRAR
            </button>       
            <a href="javascript:void(0)">
                <button type="button" class="btn btn-accept right" onclick="Consulta_Cod_Fut()"> VALIDAR</button>  
            </a>     
        </div>
    </div>
</form>