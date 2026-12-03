<?php

namespace CleanPhp\Invoicer\Domain\Repository;

use CleanPhp\Invoicer\Domain\Entity\AbstractEntity;

interface RepositoryInterface{
    public function getById(int $id);      // fetch only one record with id
    public function getAll();             // fetch all entity data
    public function persist(AbstractEntity $entity);    // save and update entity
    public function begin();            // start database transaction
    public function commit();          // transaction confirmation
}
