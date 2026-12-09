<?php


class TypeRoomService
{
    public function __construct(private TypeRoomModel $typeRoomModel)
    {
    }

    public function getAllCategory(){
        return $this->typeRoomModel->allCategory() ?? [];
    }

    public function addCategory(string $type_name, string $description, string $price, string $capacity){
        if ($type_name === "" || $price <=0 || $capacity <=0){
            return false;
        }

        return $this->typeRoomModel->addCategory($type_name, $description, $price, $capacity);
    }

    public function findTypeById(string $id){
        return $this->typeRoomModel->findTypeRoomById($id);
    }

    public function updateTypeRoom(string $type_name, string $des, int $price, int $capacity, int $id){
        return $this->typeRoomModel->updateTypeRoomById($type_name, $des, $price, $capacity, $id);
    }

    public function deleteTypeRoom(int $id){
        return $this->typeRoomModel->deleteTypeRoomById($id);
    }
}