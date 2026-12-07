<?php

namespace Hyperzod\HyperzodSdkPhp\Service;

use Hyperzod\HyperzodSdkPhp\Enums\HttpMethodEnum;

class AddressService extends AbstractService
{
   /**
    * List a customer's saved addresses (admin scope).
    *
    * @param array $params tenant_id, user_id
    *
    * @throws \Exception if the request fails
    */
   public function listAddresses(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/admin/v1/address/list', $params);
   }
}
