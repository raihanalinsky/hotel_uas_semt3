<?php


class GuestModel
{
    public function __construct(private mysqli $connect) {}

    public function findGuestByGuestId(int $id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM guests WHERE guest_id = ?;");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function findGuestByIdentityNumber(string $type, string $number)
    {
        $stmt = $this->connect->prepare("SELECT * FROM guests WHERE identity_type = ? and identity_number = ?;");
        $stmt->bind_param("ss", $type, $number);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function checkDuplicateGuestByIdentity(string $identity_type, string $identity_number, ?int $guest_id = null): bool
    {
        if ($guest_id !== null) {

            $stmt = $this->connect->prepare("SELECT * FROM guests WHERE identity_type = ? AND identity_number = ? AND guest_id != ?;");
            $stmt->bind_param("ssi", $identity_type, $identity_number, $guest_id);
        } else {
            $stmt = $this->connect->prepare("SELECT * FROM guests WHERE identity_type = ? AND identity_number = ?;");
            $stmt->bind_param("ss", $identity_type, $identity_number);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function allGuests()
    {
        $stmt = $this->connect->query("SELECT * FROM guests");
        return $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function addGuest(string $full_name, string $identity_type, string $identity_number, string $email, string $phone, string $address): bool
    {
        $stmt = $this->connect->prepare("INSERT INTO guests(full_name, identity_type, identity_number, email, phone, address) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $full_name, $identity_type, $identity_number, $email, $phone, $address);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function deleteGuestById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM guests WHERE guest_id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateGuestByIdentityNumber(string $full_name, string $identity_type, string $identity_number_new, string $phone, string $email, string $address, int $guest_id)
    {
        $stmt = $this->connect->prepare("UPDATE guests SET full_name = ?, identity_type = ?, identity_number = ?, phone = ?, email = ?, address = ? WHERE guest_id = ?;");
        $stmt->bind_param("ssssssi", $full_name, $identity_type, $identity_number_new, $phone, $email, $address, $guest_id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
