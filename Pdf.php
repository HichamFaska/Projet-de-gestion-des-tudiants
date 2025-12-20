<?php
    class Pdf extends FPDF{
        public function Header(){
            $this->SetFont('Arial', 'B', 24);
            $this->cell(0, 10, iconv('UTF-8', 'ISO-8859-1', 'La liste des étudiants du BTS'), 0, 1, 'C');
            $this->Line(10, 25, 200, 25);
        }
        public function Footer(){
            $this->SetY(-15);
            $this->Line(10, $this->GetY(), 200, $this->GetY());
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0,10, "Page {$this->PageNo()}/{nb}", 0,1,'C');
        }
    }