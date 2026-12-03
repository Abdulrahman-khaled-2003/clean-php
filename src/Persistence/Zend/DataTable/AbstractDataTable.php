<?php

namespace CleanPhp\Invoicer\Persistence\Zend\DataTable;

use CleanPhp\Invoicer\Domain\Entity\AbstractEntity;
use CleanPhp\Invoicer\Domain\Repository\RepositoryInterface;
use Override;
use Zend\Db\TableGateway\TableGateway;
use Zend\Stdlib\Hydrator\HydratorInterface;

abstract class AbstractDataTable implements RepositoryInterface{
    public function __construct(protected TableGateway $gateway , protected HydratorInterface $hydrator){
        //
    }

    public function getById(int $id)
    {
        $result = $this->gateway
                  ->select(['id' => intval($id)])
                  ->current();
        return $result ? $result : false;
    }

    public function getAll(){
        return $this->gateway->select();
    }

    public function persist(AbstractEntity $entity){
        $data = $this->hydrator->extract($entity);
        if($this->hasIdentity($entity)){
            $this->gateway->update($data , ['id' => $entity->getId()]);
        }else{
            $this->gateway->insert($data);
            $entity->setId($this->gateway->getLastInsertValue());
        }
        return $this;
    }

    public function begin(){
        $this->gateway->getAdapter()
        ->getDriver()->getConnection()->beginTransaction();
    }

    public function commit(){
        $this->gateway->getAdapter
        ->getDriver()->getConnection()->commit();
        return $this;
    }

    protected function hasIdentity(AbstractEntity $entity) {
        return !empty($entity->getId());
}
}
