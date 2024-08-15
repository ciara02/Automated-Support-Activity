<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LDAPEngineer;
use Illuminate\Support\Facades\Cache;

class LDAPController extends Controller
{
    public function LDAP_Engr(Request $request)
    {
        // Retrieve the search term from the request
        $searchTerm = $request->input('search', '');

        // Define a unique cache key based on the search term
        $cacheKey = 'ldap_engineer_search_' . md5($searchTerm);

        // Check if the search results are cached
        if (Cache::has($cacheKey)) {
            // Return cached results
            return response()->json(Cache::get($cacheKey));
        }

        // Fetch users from LDAP
        $adUsers = LDAPEngineer::fetchFromLDAP();

        // Filter the users based on the search term if it is provided
        if (!empty($searchTerm)) {
            $adUsers = array_filter($adUsers, function ($user) use ($searchTerm) {
                // Modify the condition based on how you want to search (e.g., starts with, contains)
                return stripos($user->fullName, $searchTerm) !== false; // Case-insensitive search
            });
        }

        // Convert LDAPUser instances to the associative array format expected by your frontend
        $response = array_map(function ($user) {
            return [
                'engineer' => $user->fullName,
                'email' => $user->email,
            ];
        }, $adUsers);

        // Cache the search results for a specific duration
        Cache::put($cacheKey, $response, 20 * 60);


        return response()->json($response);
    }



    public function LDAP_Supervisor(Request $request)
    {
        // Retrieve the search term from the request
        $searchTerm = $request->input('search', '');

        // Define a unique cache key based on the search term
        $cacheKey = 'ldap_supervisor_search_' . md5($searchTerm);

        // Check if the search results are cached
        if (Cache::has($cacheKey)) {
            // Return cached results
            return response()->json(Cache::get($cacheKey));
        }

        // Fetch users from LDAP
        $adUsers = LDAPEngineer::SupervisorLDAP();

        // Filter the users based on the search term if it is provided
        if (!empty($searchTerm)) {
            $adUsers = array_filter($adUsers, function ($user) use ($searchTerm) {
                // Modify the condition based on how you want to search (e.g., starts with, contains)
                return stripos($user->fullName, $searchTerm) !== false; // Case-insensitive search
            });
        }

        // Convert LDAPUser instances to the associative array format expected by your frontend
        $response = array_map(function ($user) {
            return [
                'engineer' => $user->fullName,
                'email' => $user->email,
            ];
        }, $adUsers);

        // Cache the search results for a specific duration
        Cache::put($cacheKey, $response, 20 * 60);


        return response()->json($response);
    }
}
