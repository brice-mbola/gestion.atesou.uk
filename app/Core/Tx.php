<?php
// Transaction sur les deux bases (gestion + employés) : tout est annulé ensemble en cas d erreur.
class Tx {
  static function both(callable $f){ $a=Database::pdo(); $b=Employes::pdo(); $a->beginTransaction(); $b->beginTransaction();
    try{ $r=$f(); $b->commit(); $a->commit(); return $r; }
    catch(Throwable $e){ if($b->inTransaction()) $b->rollBack(); if($a->inTransaction()) $a->rollBack(); throw $e; } }
}
