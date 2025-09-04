<div class="row">
	<div class="col-lg-12 col-md-12">		
		{php_open} 
                
                echo create_breadcrumb();		
                echo $this->session->flashdata('notify');
                
                {php_close}
	</div>
</div><!-- /.row -->

{php_open} echo form_open(site_url('{table}/' . $action),'role="form" class="form" id="form_{table}" data-parsley-validate'); {php_close}
<div class="card">
    <div class="card-header"><i class="fa fa-signal"></i> </div>
     
      <div class="card-body">
            {forms}           
               <div class="form-group">
                <label for="{field}" class="control-label">{label}</label>                                                  
                  {php_open}                  
                   echo {input}             
                  {php_close}
                 {php_open} echo form_error('{field}');{php_close}                
              </div> <!--/ {label_comment} -->
               {/forms}
                          
      </div> <!--/ Panel Body --> 
      
      <div class="card-footer">
          <div class="row"> 
              <div class="col-md-10 col-sm-12 offset-md-2 offset-sm-0">
                   <a href="{php_open} echo site_url('{table}'); {php_close}" class="btn btn-secondary">
                       <i class="fa fa-chevron-left"></i> Kembali
                   </a> 
                    <button type="submit" class="btn btn-primary" name="post">
                        <i class="fa fa-save"></i> Simpan
                    </button>                  
              </div>
          </div>
    </div><!--/ Panel Footer -->    
      
</div><!--/ Panel -->
{php_open} echo form_close(); {php_close} 
