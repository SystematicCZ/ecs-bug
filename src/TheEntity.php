<?php
namespace App;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class TheEntity
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
}
