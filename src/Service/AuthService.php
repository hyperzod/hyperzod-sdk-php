<?php

namespace Hyperzod\HyperzodSdkPhp\Service;

use Hyperzod\HyperzodSdkPhp\Enums\HttpMethodEnum;

class AuthService extends AbstractService
{
   /**
    * Get logged in user
    *
    * @param array $params
    *
    * @throws \Hyperzod\HyperzodSdkPhp\Exception\ApiErrorException if the request fails
    *
    */
   public function me(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/auth/v1/me', $params);
   }

   public function users(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/auth/v1/user/all', $params);
   }

   public function showUser(int $user_id, array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/auth/v1/user/' . $user_id, $params);
   }

   public function searchUser(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/auth/v1/user/search', $params);
   }

   /**
    * List the tenant's users (admin scope, /admin/v1).
    *
    * @param array $params tenant_id, page, per_page
    *
    * @throws \Exception if the request fails
    */
   public function listUsers(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/admin/v1/auth/user/all', $params);
   }

   /**
    * Search the tenant's users (admin scope, /admin/v1).
    *
    * @param array $params tenant_id, q, page, per_page
    *
    * @throws \Exception if the request fails
    */
   public function searchUsers(array $params)
   {
      return $this->request(HttpMethodEnum::GET, '/admin/v1/auth/user/search', $params);
   }
}
