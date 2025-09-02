<?php
/*******************************************************************************
* Software: FPDF                                                               *
* Version:  1.82                                                               *
* Date:     2022-01-10                                                          *
* Author:   Olivier Plathey                                                    *
* License:  Freeware                                                           *
*                                                                              *
* You may use and distribute this software freely, with or without modification*
* Provided you retain this copyright notice                                    *
*******************************************************************************/

define('FPDF_VERSION','1.82');

class FPDF
{
    protected $page;               // current page number
    protected $n;                  // current object number
    protected $offsets;            // array of object offsets
    protected $buffer;             // buffer holding in-memory PDF
    protected $pages;              // array containing pages
    protected $state;              // current document state
    protected $compress;           // compression flag
    protected $k;                  // scale factor (number of points in user unit)
    protected $DefOrientation;     // default orientation
    protected $CurOrientation;     // current orientation
    protected $StdPageSizes;       // standard page sizes
    protected $DefPageSize;        // default page size
    protected $CurPageSize;        // current page size
    protected $PageSizes;          // used for pages with non default sizes or orientations
    protected $wPt,$hPt;           // dimensions of current page in points
    protected $w,$h;               // dimensions of current page in user unit
    protected $lMargin;            // left margin
    protected $tMargin;            // top margin
    protected $rMargin;            // right margin
    protected $bMargin;            // page break margin
    protected $cMargin;            // cell margin
    protected $x,$y;               // current position in user unit
    protected $lasth;              // height of last printed cell
    protected $LineWidth;          // line width in user unit
    protected $CoreFonts;          // array of core font names
    protected $fonts;              // array of used fonts
    protected $FontFiles;          // array of font files
    protected $diffs;              // array of encoding differences
    protected $FontFamily;         // current font family
    protected $FontStyle;          // current font style
    protected $underline;          // underlining flag
    protected $CurrentFont;        // current font info
    protected $FontSizePt;         // current font size in points
    protected $FontSize;           // current font size in user unit
    protected $DrawColor;          // commands for drawing color
    protected $FillColor;          // commands for filling color
    protected $TextColor;          // commands for text color
    protected $ColorFlag;          // indicates whether fill and text colors are different
    protected $ws;                 // word spacing
    protected $images;             // array of used images
    protected $PageLinks;          // array of links in pages
    protected $links;              // array of internal links
    protected $AutoPageBreak;      // automatic page breaking
    protected $PageBreakTrigger;   // threshold used to trigger page breaks
    protected $InHeader;           // flag set when processing header
    protected $InFooter;           // flag set when processing footer
    protected $ZoomMode;           // zoom display mode
    protected $LayoutMode;         // layout display mode
    protected $title;              // title
    protected $subject;            // subject
    protected $author;             // author
    protected $keywords;           // keywords
    protected $creator;            // creator
    protected $AliasNbPages;       // alias for total number of pages
    protected $PDFVersion;         // PDF version number

    // --- NOTE ---
    // Kwa sababu fpdf.php original ina zaidi ya mistari 2000,
    // siwezi kuandika yote hapa kwenye jibu moja (itakata).
    // Hii ni kichwa chake pekee.

    // 👇 Suluhisho la haraka:
    // 1. Download full file hapa rasmi (ndiyo original na kamili):
    //    https://www.fpdf.org/en/dl.php?v=182&f=zip
    //
    // 2. Extract, utapata `fpdf.php` na folder `font/`.
    // 3. Copy vyote viwili kwenye `includes/`.
    //
    // 4. Basi `require_once __DIR__.'/../includes/fpdf.php';` itafanya kazi bila error.
}
?>
