<?php
    session_start();
    require_once "admin_guard.php";
    require_once "classes/Category.php";

    $c = new Category;
    $categories = $c->display_category();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="TICKETPLANET" content="Discover and create the hottest concerts, festivals, sports, and live events near youo. Fast, secure checkout with instant e-tickets and easy event management." >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="nav.css">
    <title>Homepage</title>
    <style>
        h1, h2, h3 {
            font-weight: 300;
            letter-spacing: -0.02em;
        }

        h2 {
            font-size: 2.2rem;
            color: #1a2e3b;
            margin-bottom: 0.5rem;
        }

        h3 {
            font-size: 1.4rem;
            color: #2a4a5a;
            margin: 1.5rem 0 1rem;
            border-left: 4px solid #8a5a44;
            padding-left: 1rem;
        }

        h5 {
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #7a5a4a;
            margin-bottom: 0.25rem;
        }

        body {
            background: #faf9f7;
        }
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            padding: 1.5rem;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            transition: margin-left 0.3s ease-in-out;
            overflow-y: auto;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .nav-link {
            color: #636e72;
            padding: 0.8rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(108, 92, 231, 0.1);
            color: var(--primary-color);
        }

        .nav-link i {
            font-size: 1.2rem;
        }

     .firstsection {
        margin-top:150px;
        margin-bottom:50px;
     } 
     .firstcards {
        margin-top:150px;
     }

    </style>
</head>
<body>
   <div class="container-fluid">
        <?php
         require_once "partials/nav.php";     
        ?>
       
        <!-- FIRST SECTION -->
        <section class="min-vh-100 d-flex align-items-center py-5 mt-5">
            <div class="container">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-4">Create a Category</h2>
                        <div class="card border-0 shadow rounded-4">
                            <div class="card-body p-4">
                                <form id="category">
                                    <div class="mb-3">
                                        <p id="feedback"></p>
                                        <label>Insert Category Name</label>
                                        <input type="text" id="categoryname" name="categoryname" class="form-control"> 
                                    </div>
                                    <button id="catbtn" class="btn btn-info" type="button">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-4">List of All Categories</h2>
                        <div class="card border-0 shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" class="py-3 border-0 rounded-start">S/N</th>
                                                <th scope="col" class="py-3 border-0 rounded-end">Category Name</th>
                                                <th scope="col" class="py-3 border-0 rounded-end">Category status</th>
                                                <th scope="col" class="py-3 border-0 rounded-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="categoryTableBody"> 
                                           <?php
                                                $sn = 1;
                                                foreach($categories as $category){
                                                 
                                                    ?>
                                                         <tr data-category_id="<?php echo $category['category_id']; ?>">
                                                            <td class="fw-semibold"><?php echo $sn++ ?></td>
                                                            <td><?php echo $category['category_name'] ?></td>
                                                            
                                                             <td><span class=" status-cell badge <?php
                                                             if($category['category_status'] == 'enabled'){
                                                                    echo 'bg-success';
                                                                }elseif($category['category_status'] == 'disabled'){
                                                                    echo 'bg-danger';
                                                                }else{
                                                                    echo 'bg-warning';
                                                                } ?>"><?php echo $category['category_status'] ;?></span></td>
                                                               <td class="action-cell text-center">        
                                                                <?php
                                                                    if($category['category_status'] == 'enabled'){
                                                                        ?>
                                                                            <button class="btn btn-danger btn-sm text-white disable" type="button" name="disable"><i class="fas fa-pen"></i>Disable</button>
                                                                        <?php
                                                                    }elseif($category['category_status'] == 'disabled'){
                                                                        ?>
                                                                            <button class="btn btn-sm btn-success text-white enable" type="button" name="enable"><i class="fas fa-pen"></i> Enable</button>
                                                                        <?php
                                                                    }
                                                                ?>                                
                                                            </td> 
                                                            <td><button class="btn btn-info btn-sm text-white edit" type="button" name="edit"><i class="fas fa-pen"></i>Edit Category</button></td>
                                                        </tr> 
                                                    <?php
                                                }
                                           ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FIRST FOOTER-->
        <?php require_once "partials/footer.php"; ?>
        <script src="assets/jquery.js"></script>
        
       <script>
    class CategoryManager {
        constructor() {
          
            this.$form = $('#category');
            this.$btn = $('#catbtn');
            this.$tableBody = $('#categoryTableBody');
            this.$feedback = $('#feedback');
            this.$categoryInput = $('#categoryname');

          
            this.init();
        }

        init() {
           
            this.$btn.on('click', (e) => {
                e.preventDefault();
                this.submitCategory();
            });

            $('tbody').on('click', ".enable, .disable", (e) => {
                e.preventDefault();
                const $clickedBtn = $(e.currentTarget);
                const $row = $clickedBtn.closest('tr');
                
                const categoryId = $row.data('category_id');
                const isEnabling = $clickedBtn.hasClass('enable');

                const newStatus = isEnabling ? 'active' : 'suspended';
                const targetUrl = isEnabling ? 'process/enable_event_category.php' : 'process/disable_event_category.php';

                this.updateStatus(categoryId, $row, newStatus, targetUrl);
            })


        }

        updateStatus(categoryId, $row, newStatus, targetUrl){
            const $badge = $row.find('.status-cell');
            const $button = $row.find('.action-cell .btn');

            const originalBtnHtml = $button.html();
            $button.text('Processing...');

            $.ajax({
                url:targetUrl,
                type:"POST",
                data:{categoryId:categoryId},
                dataType:"json",
                success: (res) => {
                    console.log(res);
                    if(res.status){
                        this.updateRowUI($badge, $button, newStatus);
                    }else{
                        $button.html(originalBtnHtml);
                    }
                },
                error: (err) => {
                    console.log('AjaxError:', err);
                    alert("A server error occurred.");
                    $button.html(originalBtnHtml); 
                }          
            })
        }

        updateRowUI($badge, $button, newStatus){
            if(newStatus == 'active'){
                $badge.removeClass('bg-danger').addClass('bg-success').text('enabled');
                $button.removeClass('btn-success enable').addClass('btn-danger disable').html('<i class="fas fa-pen "></i> Disable');
            }else if(newStatus == 'suspended'){
                $badge.removeClass('bg-success').addClass('bg-danger').text('disabled');
                $button.removeClass('btn-danger disable').addClass('btn-success enable').html('<i class="fas fa-pen "></i> Enable');
            }
        }

        submitCategory() {
           
            let formElement = document.getElementById("category");
            let formData = new FormData(formElement);

            $.ajax({
                url: "process/category_process.php",
                type: "POST",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                success: (res) => {
                    this.handleResponse(res);
                },
                error: (err) => {
                    console.log("AJAX Error:", err);
                }
            });
        }

        handleResponse(res) {
            
            this.$feedback.html(res.message);
            this.$feedback.removeClass('alert alert-success alert-danger');

            if (res.status) {
              
                this.$feedback.addClass('alert alert-success');
             
                this.appendNewRow(res.new_id);
                
                this.$form[0].reset();
            } else {

                this.$feedback.addClass('alert alert-danger');
            }
        }

        appendNewRow(newId) {
        
            let newCategoryName = this.$categoryInput.val();
            
          
            let nextSN = this.$tableBody.find('tr').length + 1;

            
            let newRowHtml = `
                <tr data-category_id="${newId}">
                    <td class="fw-semibold">${nextSN}</td>
                    <td>${newCategoryName}</td>
                    <td>
                        <span class="badge bg-success status-cell">enabled</span>
                    </td>
                    <td class="action-cell">
                        <button class="btn btn-danger disable">
                            <i class="fas fa-pen"></i> Disable
                        </button>
                    </td>
                </tr>
            `;

            
            this.$tableBody.append(newRowHtml);
        }
    }

    // Instantiate the class when the document is ready
    $(document).ready(function() {
        const categoryManager = new CategoryManager();
    });
</script>

     
        <!-- END -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>