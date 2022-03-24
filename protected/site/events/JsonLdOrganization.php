<?php

namespace site\events;

use argilla\core\jsonLd\Jsonld;
use League\Event\AbstractListener;
use League\Event\EventInterface;

class JsonLdOrganization extends AbstractListener
{
  public function handle(EventInterface $event)
  {
    Jsonld::register(
      (new \argilla\core\jsonLd\Organization())
        ->setName('ПоловЪ – салон напольных покрытий')
        ->setAddress(
          (new \argilla\core\jsonLd\PostalAddress())
            ->setAddressLocality('Москва')
            ->setStreetAddress('ул. Дорогобужская, д.14, корпус 1, подъезд 7')
            ->setPostalCode('121354')
        )
        ->addEmail('info@polov.ru')
        ->addTelephone('+7 (800) 444-65-62')
        ->addTelephone('+7 (495) 740-65-62')
        //->addSameAs('https://www.instagram.com/polov.ru/')
        ->addSameAs('https://vk.com/polov_ru')
        //->addSameAs('https://www.facebook.com/polov24/')
    );

    Jsonld::register(
      (new \argilla\core\jsonLd\LocalBusiness())
        ->setName('ПоловЪ – салон напольных покрытий')
        ->setAddress('г. Москва, ул. Дорогобужская, д.14, корпус 1, подъезд 7')
        ->addEmail('info@polov.ru')
        ->addTelephone('+7 (800) 444-65-62')
        ->addTelephone('+7 (495) 740-65-62')
        ->addOpeningHours("Mo-Su 10:00-19:00")
        ->setPriceRange("5.0000-69000.0000RUB")
        ->setImage("https://polov.ru/images/nexoos/logo_bottom.png")
    );
  }
}
