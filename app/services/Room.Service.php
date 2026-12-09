<?php

class RoomService
{
    public function __construct(private RoomModel $roomModel)
    {}

    public function getAllRooms(){
        return $this->roomModel->allRooms();
    }

    public function addCategory(){
        
    }
}