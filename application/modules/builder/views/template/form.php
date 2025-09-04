
<h2>{table_name}</h2>

{php_open} 
    echo $this->session->flashdata('notify');
{php_close}


<!-- <div class="row">
    <div class="col-lg-12 col-md-12">        
        {php_open} 
                
                echo create_breadcrumb();        
                echo $this->session->flashdata('notify');
                
    {php_close}
    </div>
</div> -->

{php_open} echo form_open(site_url('{table}/' . $action),'role="form" class="form-horizontal" id="form_{table}" parsley-validate'); {php_close}               
<div class="card">
    <div class="card-header"><i class="fa fa-edit"></i> </div>
     
      <div class="card-body">
         
            {forms}           
               <div class="form-group">
                   <label for="{field}" class="col-sm-2 control-label">{label}</label>
                <div class="col-sm-6">                                   
                  {php_open}                  
                   echo {input}             
                  {php_close}
                 {php_open} echo form_error('{field}');{php_close}
                </div>
              </div> <!--/ {label_comment} -->
               {/forms}
           
      </div> <!--/ Panel Body -->
    <div class="card-footer">
          <div class="row"> 
              <!-- <div class="col-md-10 col-sm-12 offset-md-2 offset-sm-0"> -->
              <div class="col-md-12 col-sm-12 col-lg-12 text-right">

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