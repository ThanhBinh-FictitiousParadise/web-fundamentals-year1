<?php

$conn = initConnection();
if (isset($_POST['q'])) {
    $query = $_POST['q'];
} else if (isset($_GET['q'])) {
    $query = $_GET['q'];
}

if (isset($_POST['q']) || isset($_GET['q'])) {
    $delimeters = [',', '.', '!', '?'];
    $newQuery = str_replace($delimeters, " ", $query);
    $newNewQuery = str_replace("  ", " ", $newQuery);
    $newNewNewQuery = str_replace("  ", " ", $newQuery);
    $testing = explode(" ", $newNewNewQuery);

    $arrayme = array();
    for ($i = 0; $i < count($testing); $i++) {
        $me = str_replace('%', '\%', $testing[$i]);
        $arrayme[] = "prd_name LIKE '%$me%'";
    }
    $str = " " . implode(' or ', $arrayme) . " ";
} else {
    $str = null;
}
?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Books</a></li>
            <li><a class="crumbs" href="index.php?page=sales">Sales manage</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">SALES</h1>
            <div id="adder">
                <h3 id="headingo" style="color: white;margin-bottom: 20px;">On sales list</h3>

                <a href="index.php?page=sales&minipage=onsale" class="button-42" style="margin-right: 20px;font-size: 16px;text-decoration:none;" role="button">On sales&nbsp;<i class="fa fa-solid fa-tag fa-sm"></i></a>
                <a href="index.php?page=sales&minipage=notonsale" class="button-42" style="font-size: 16px;text-decoration:none;" role="button">Not on sales</a>

            </div>
            <div id="addercontent">
                <div class="row">
                    <div class="col-6">
                        <a href="index.php?page=sales&minipage=allproduct" class="btn shadow dabtnsale" style="margin-right: 20px;color: white; text-decoration: none;"><i class="fa fa-solid fa-tags fa-sm" style="color: white;text-decoration:none;"></i>&nbsp;All products</a>
                        <a class="btn shadow dabtn" style="background-color: darkgreen;color: white; text-decoration: none;"><i class="fa fa-solid fa-pen fa-sm"></i>&nbsp;By authors</a>
                        <a class="btn shadow dabtnsale" style="color: white; text-decoration: none;"><i class="fa fa-solid fa-gift fa-sm" style="color: white;text-decoration:none;"></i>&nbsp;coupons</a>
                    </div>
                    <div class="col-6">
                        <form method="POST" class="d-flex align-items-center flex-nowrap" style="width: 200px; margin-left: 255px;">
                            <input class="form-control mt-3" type="search" name="q" placeholder="search" aria-label="Search">
                            <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                        </form>
                    </div>

                </div>

                <?php
                if (isset($_GET['minipage'])) {
                    $minipage = strtolower($_GET['minipage']);
                    switch ($minipage) {
                        case 'onsale':
                            include_once "module/sales/onsale.php";
                            break;
                        case 'notonsale':
                            include_once "module/sales/notonsale.php";
                            break;
                        case 'allproduct':
                            include_once "module/sales/allproduct.php";
                            break;
                    }
                } else {
                    include_once "module/sales/onsale.php";
                }
                ?>


            </div>

            <!-- The Modal -->

            <div id="simpleModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="closeBtn">&times;</span>
                        <h2>Please Read!</h2>
                    </div>
                    <div class="modal-body">
                        <p>Deleting an user:</p>
                        <p>
                            By clicking the delete button, you're deleting an existing product availvable, before proceeding, make sure you've inform the user about the deletion.
                        <p>PLEASE NOTE: This action can be reverse back by going to the trash bin and restore, but please note that after 30days the information about the user will dissapear forever!
                            <br>Thank you for your business!
                        </p>
                        <span style="padding-left: 550px;">
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="cunny" style="margin-right:20px" class="buttonConfirm" type="button">
                                DELETE
                            </a>
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680"><button class="buttonConfirm" onclick="closeModal()">BACK</button></a>
                        </span>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>