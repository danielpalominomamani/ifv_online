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
            

    @media (max-width: 768px) {
        .label {
            font-size: 15px !important;
        }
        .btn {
            margin: 0px 0px !important;
        }
    }

    .swal2-header{
        display: flex;
        flex-direction: column;
        align-items: center;
        background: #2763f6;
        padding: 15px 50px;
        
        text-align:center;
    }
    
    .fondoinput{
        background:#cdcfd4;
    }
    .label{
        font-size: 22px ;
        margin: 0 auto;
        color: #000;
    }
    .texto{
        font-size: 14px !important;
        color: #000 !important;
        margin: 5px auto;
    }
    .blancos{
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

    .form-control2{
        height: calc(1.3em + 1.3rem + 10px) !important;
        font-size: 15px;
        padding: 0.5rem 0rem;
        width: 100%;
        border: 1px solid #bfc9d4;
        color: #3b3f5c;
        border-radius: 6px;
        letter-spacing: 1px;
        /*text-align:center;*/
    }
    
    .form-control2:focus{
        box-shadow: 0 0 5px 2px rgba(194, 213, 255, 0.619608) !important;
        border-color: #4361ee !important;
        color: #3b3f5c !important;
        background-color: #fff;
        outline: 0;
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
</style>
<form id="formulario_envio" method="POST" enctype="multipart/form-data" class="needs-validation">
    <div class="swal2-header" style="background: #2763f6;">
        <div class="col-md-11 row">
            <div class="col-md-12">
                <label class="label blancos" >Por favor ingresa<br>el DNI del estudiante.</label>
            </div>
        </div>  		                	        
    </div> 
    <div class="modal-body botones" style="max-height:450px; overflow:auto;">
        <div class="col-md-11 row">
            <div class="col-md-12">
                <input class="form-control fondoinput" id="num_doc_envio_documento" name="num_doc_envio_documento" 
                maxlength="10" onkeypress="return soloNumeros(event)">
            </div>
        </div>  
        <div class="col-md-11 row">
            <div class="col-md-12">
                <label class="texto" >Documento a Enviar</label>
            </div>
        </div>  
        <div class="col-md-11 row">
            <div class="col-md-12">
                <div id="num_doc_prove">
                    <select class="form-control2 form-select text-center fondoinput"  id="id_documento" name="id_documento">
                        <option value="0" >Seleccione</option>
                        <?php foreach($list_documento as $list){?>
                            <option value="<?php echo $list['id_documento'] ?>" ><?php echo $list['nombre'] ?></option>    
                        <?php }?>
                    </select>
                </div>
            </div>
        </div>  
        <div class="botones">
            <button class="btn btn-cancel left cerrar_envio_documento" data-dismiss="modal" aria-label="Close">
                CERRAR
            </button>
            <a type="button" class="btn btn-accept right" href="javascript:void(0)" onclick="Envio_Documentos()">VALIDAR</a>
        </div>     	                	        
    </div> 
 </form>