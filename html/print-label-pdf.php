<?php 
/*******************************************************************************
* COPYRIGHT (C) 726 TECHNOLOGY INC, 2017 - 2026            ALL RIGHTS RESERVED *
*******************************************************************************/
//
// Print Name Tag Label - PDF - Multi Size Support - v8.11.09
//
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    if (array_key_exists("Access-Control-Request-Private-Network", $_SERVER)) {
        header("Access-Control-Allow-Private-Network: true");
    }

    http_response_code(200);

    exit;
}

function PDF_show_xy_right(&$xypdf, &$xyfont, $xytext, $xright, $ybottom) {
    $xyfontsize = pdf_get_value($xypdf, "fontsize", 0);
    $width = pdf_stringwidth($xypdf, $xytext, $xyfont, $xyfontsize);

    PDF_show_xy($xypdf, $xytext, $xright - $width, $ybottom);
}

date_default_timezone_set('America/Phoenix');

$labelSize = isset($_GET["size"]) ? htmlspecialchars($_GET["size"], ENT_QUOTES, 'UTF-8') : "3x1";
if (empty($labelSize)) {
    $labelSize = "3x1";
}

$fname = isset($_GET["fname"]) ? trim($_GET["fname"]) : "";
$clientFNameTemp = ($fname === "") ? "Client" : htmlspecialchars($fname, ENT_QUOTES, 'UTF-8');
$clientFName = htmlspecialchars_decode(str_replace("&#34;", "\"", $clientFNameTemp));

$lname = isset($_GET["lname"]) ? trim($_GET["lname"]) : "";
$clientLNameTemp = ($lname === "") ? "Name" : htmlspecialchars($lname, ENT_QUOTES, 'UTF-8');
$clientLName = htmlspecialchars_decode(str_replace("&#34;", "\"", $clientLNameTemp));

$origin = isset($_GET["origin"]) ? trim($_GET["origin"]) : ""; 
$originNameTemp = ($origin === "") ? "" : htmlspecialchars($origin, ENT_QUOTES, 'UTF-8');
$originName = htmlspecialchars_decode(str_replace("&#34;", "\"", $originNameTemp));

$dow = isset($_GET["dow"]) ? trim($_GET["dow"]) : ""; 
$dowName = ($dow === "") ? date('l') : htmlspecialchars($dow, ENT_QUOTES, 'UTF-8');

$stage = isset($_GET["stage"]) ? trim($_GET["stage"]) : ""; 
$stageNameTemp = ($stage === "") ? "" : htmlspecialchars($stage, ENT_QUOTES, 'UTF-8');
$stageName = " " . htmlspecialchars_decode(str_replace("&#34;", "\"", $stageNameTemp));

$escapedName = str_replace(" ", "-", $fname . " " . $lname);
$instance = "LABEL-" . $escapedName . "-" . date("Y-m-d-H-i-s") . ".pdf";
$p2 = PDF_new();

if (PDF_begin_document($p2, "./tags/" . $instance, "") == 0) {
    die("Error: " . PDF_get_errmsg($p2));
}

PDF_set_info($p2, "Creator", "print-label-pdf.php");
PDF_set_info($p2, "Author", "726 TECHNOLOGY INC");
PDF_set_info($p2, "Title", "CLIENT NAME LABEL");

$fontHelveticaBold = PDF_load_font($p2, "Helvetica-Bold", "winansi", "");

switch ($labelSize) {
    case "3x2":
        PDF_begin_page_ext($p2, 216, 144, "");
        PDF_set_parameter($p2, "textformat", "utf8");


        PDF_setfont($p2, $fontHelveticaBold, 20.0);
        PDF_show_xy($p2, $clientFName, 18, 85);
        PDF_show_xy($p2, $clientLName, 18, 45);  
                
        break;
    case "3x1": default:         
        PDF_begin_page_ext($p2, 216, 72, "");
        PDF_set_parameter($p2, "textformat", "utf8");

        PDF_setfont($p2, $fontHelveticaBold, 17.0);
        PDF_show_xy($p2, $clientFName, 6, 36);
        PDF_show_xy($p2, $clientLName, 6, 14);  

        PDF_setfont($p2, $fontHelveticaBold, 9.0);
        PDF_show_xy($p2, $originName, 6, 62);
        PDF_show_xy_right($p2, $fontHelveticaBold, trim($dowName . $stageName), 202, 62);

        break;
}
    
PDF_end_page_ext($p2, "");   
PDF_end_document($p2, "");

exec("./print-label.sh " . escapeshellarg($instance));
