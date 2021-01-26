<?php

namespace site\events;

use argilla\core\jsonLd\Jsonld;
use League\Event\AbstractListener;
use League\Event\EventInterface;

class JsonLdOrganization  extends AbstractListener
{
  public function handle(EventInterface $event)
  {
    Jsonld::register(
      (new \argilla\core\jsonLd\Organization())
        ->setName('ПоловЪ – салон напольных покрытий')
        ->setAddress(
          (new \argilla\core\jsonLd\PostalAddress())
            ->setAddressLocality('Москва')
            ->setStreetAddress('ул. Дорогобужская, д.14, корпус 1, подъезд 33')
            ->setPostalCode('121354')
        )
        ->addEmail('test@test.ru')
        ->addEmail('test@test2.ru')
        ->addTelephone('123412341234')
        ->addTelephone('12341222222')
        ->addSameAs('https://www.instagram.com/polov.ru/')
        ->addSameAs('https://www.facebook.com/polov24/')
    );

    Jsonld::register(
      (new \argilla\core\jsonLd\LocalBusiness())
        ->setName('ПоловЪ – салон напольных покрытий')
        ->setAddress(
          (new \argilla\core\jsonLd\PostalAddress())
            ->setAddressLocality('Москва')
            ->setStreetAddress('ул. Дорогобужская, д.14, корпус 1, подъезд 33')
            ->setPostalCode('121354')
        )
        ->addEmail('test@test.ru')
        ->addEmail('test@test2.ru')
        ->addTelephone('123412341234')
        ->addTelephone('12341222222')
        ->addSameAs('https://www.instagram.com/polov.ru/')
        ->addSameAs('https://www.facebook.com/polov24/')
        ->addOpeningHours("Mo-Su 10:00-19:00")
        ->addOpeningHours("Mo-Su 11:00-19:00")
        ->setPriceRange("5.0000-69000.0000RUB")
        ->setImage("https://polov.ru/images/nexoos/logo_bottom.png")
    );
  }
}
