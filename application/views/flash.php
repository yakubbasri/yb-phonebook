<div class="flash">
                       <?php if($this->session->flashdata('item')==1&&$this->session->flashdata('item')!=""){ ?>
                          <div class="alert alert-success"><?php echo "New Contact Successfully added"; ?></div>
                      <?php }else if($this->session->flashdata('item')==2&&$this->session->flashdata('item')!=""){ ?>
                          <div class="alert alert-danger"><?php echo "Failed to Store Contact"; ?></div>
                      <?php } ?>

                      <?php if($this->session->flashdata('item')==3&&$this->session->flashdata('item')!=""){ ?>
                        <div class="alert alert-success"><?php echo "Contact successfully update"; ?></div>
                      <?php } else if($this->session->flashdata('item')==4&&$this->session->flashdata('item')!=""){ ?>
                          <div class="alert alert-danger"><?php echo "Contact failed to update"; ?></div>
                      <?php } ?>

                      <?php if($this->session->flashdata('item')==5&&$this->session->flashdata('item')!=""){ ?>
                          <div class="alert alert-success"><?php echo "Contact successfully deleted"; ?></div>
                      <?php } else if($this->session->flashdata('item')==6&&$this->session->flashdata('item')!=""){ ?>
                          <div class="alert alert-danger"><?php echo "Fail to delete contact"; ?></div>
                      <?php } ?>

                      <!-- Destroy flashdata session from keep appearing --> 
                      <?php 
                        if(isset($_SESSION['item'])){
                          unset($_SESSION['item']);
                      }
                      ?>
</div>