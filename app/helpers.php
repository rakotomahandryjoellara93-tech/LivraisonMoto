<?php
/** Échappe pour l'affichage HTML. */
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES); }
/** Formate un montant en Ariary : 12 500 Ar */
function ar($v): string { return number_format((float) $v, 0, ',', ' ') . ' Ar'; }
