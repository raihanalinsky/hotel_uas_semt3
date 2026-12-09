<?php

class RoomController
{
    public function __construct(private RoomService $roomService)
    {
    }

    public function index(){
        $all_rooms = $this->roomService->getAllRooms();
        
        require_once "../app/views/rooms/room.php";
    }

    public function addViewRoom(){
        require_once "../app/views/rooms/add_room.php";
 
    }
    

}