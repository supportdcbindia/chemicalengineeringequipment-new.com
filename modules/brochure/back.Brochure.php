<?php

if ($dxa == "add") {
    if ($_POST) {
        if (isset($_FILES['brochure']) && $_FILES['brochure']['name'] != "") {

            $dirPath = DIRPATH . "/upload/brochure";
            array_map('unlink', array_filter((array) glob($dirPath . "/*")));

            $res = uploadFileWithRealName($_FILES['brochure'], "../upload/brochure/");

            if ($res['1'] == "") {
                Notification::pushMessage("Brochure has been Added successfully");
                Redirect::to("brochure", "back", "add");
            } else {
                // $_SESSION['error_msg'][] = $res['0'];
                Notification::pushError($res['0']);
                Redirect::to("brochure", "back", "add");
            }
        } else {
            // $_SESSION['error_msg'] = "Please upload a file";
            Notification::pushError("Please upload a file");
            Redirect::to("brochure", "back", "add");
        }
    }

    include("form.php");
}
