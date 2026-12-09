<?php


class GuestModel
{
    public function __construct(private mysqli $connect) {}

    public function findGuestByIdentityNumber(int $num, string $type)
    {
        $stmt = $this->connect->prepare("SELECT * FROM guests WHERE identity_number = ? AND identity_type = ?;");
        $stmt->bind_param("is", $num, $type);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function allGuests()
    {
        $stmt = $this->connect->query("SELECT * FROM guests");
        return $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function addGuest(string $full_name, string $identity_type, int $identity_number, string $email, string $address): bool
    {
        $stmt = $this->connect->prepare("INSERT INTO guests(full_name, identity_type, identity_number, email, address) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssiss", $full_name, $identity_type, $identity_number, $email, $address);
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
}
