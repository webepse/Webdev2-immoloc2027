<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;


class UserImgModify
{

    #[Assert\NotBlank(message: "Veuillez ajouter une image")]
    #[Assert\Image(mimeTypes: ["image/png", "image/jpeg", "image/jpg", "image/gif", "image/svg+xml", "image/webp"], mimeTypesMessage: "Vous devez upload un fichier jpg, jpeg, png, gif ou svg")]
    #[Assert\File(maxSize: "1024k", maxSizeMessage: "La taille du fichier est trop grande")]
    private ?string $newPicture = null;


    public function getNewPicture(): ?string
    {
        return $this->newPicture;
    }

    public function setNewPicture(string $newPicture): static
    {
        $this->newPicture = $newPicture;

        return $this;
    }
}
