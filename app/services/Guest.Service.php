<?php

class GuestService
{
    public function __construct(private GuestModel $guestModel) {}

    public function getGuestByIdentityNumber(int $num, string $type)
    {
        return $this->guestModel->findGuestByIdentityNumber($num, $type);
    }

    public function getAllGuests()
    {
        return $this->guestModel->allGuests();
    }

    public function addNewGuest(string $full_name, string $identity_type, int $identity_number, string $email, string $address) {
        $guest = $this->guestModel->findGuestByIdentityNumber($identity_number, $identity_type);

        if (!empty($guest)){
            return false;
        }

        return $this->guestModel->addGuest($full_name, $identity_type, $identity_number, $email, $address);
    }

    public function deleteGuestById(int $id){
        return $this->guestModel->deleteGuestById($id);
    }
}
