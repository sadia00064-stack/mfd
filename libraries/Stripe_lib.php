<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
/** 
 * Stripe Library for CodeIgniter 3.x 

 * This library requires the Stripe PHP bindings and it should be placed in the third_party folder. 
 * It also requires Stripe API configuration file and it should be placed in the config directory. 
 * 

 */ 
 
class Stripe_lib{ 
    var $CI; 
    var $api_error; 
     
    function __construct(){ 
        $this->api_error = ''; 
        $this->CI =& get_instance(); 
        $this->CI->load->config('stripe'); 
         
        // Include the Stripe PHP bindings library 
        require APPPATH .'third_party/stripe-php/init.php'; 
         
        // Set API key 
        \Stripe\Stripe::setApiKey($this->CI->config->item('stripe_api_key')); 
    } 

    function getPublicKey()
    {
        return $this->CI->config->item('stripe_publishable_key');
    }
 
    function addCustomer($name, $email, $token){ 
        try { 
            // Add customer to stripe 
            $customer = \Stripe\Customer::create(array( 
                'name' => $name, 
                'email' => $email, 
                'source'  => $token 
            )); 
            return $customer; 
        }catch(Exception $e) { 
            $this->api_error = $e->getMessage(); 
            return false; 
        } 
    } 

    function createPlan($planName, $planPrice, $planInterval){ 
        // Convert price to cents 
        $priceCents = ($planPrice*100); 
        $currency = $this->CI->config->item('stripe_currency'); 
         
        try { 
            // Create a plan 
            $plan = \Stripe\Plan::create(array( 
                "product" => [ 
                    "name" => $planName 
                ], 
                "amount" => $priceCents, 
                "currency" => $currency, 
                "interval" => $planInterval, 
                "interval_count" => 1 
            )); 
            return $plan; 
        }catch(Exception $e) { 
            $this->api_error = $e->getMessage(); 
            return false; 
        } 
    } 

    function createSubscription($customerID, $planID){ 
        try { 
            // Creates a new subscription 
            $subscription = \Stripe\Subscription::create(array( 
                "customer" => $customerID, 
                "items" => array( 
                    array( 
                        "plan" => $planID 
                    ), 
                ), 
            )); 
             
            // Retrieve charge details 
            $subsData = $subscription->jsonSerialize(); 
            return $subsData; 
        }catch(Exception $e) { 
            $this->api_error = $e->getMessage(); 
            return false; 
        } 
    } 


    
     
    function createCharge($customerId, $itemName, $itemPrice, $orderID){ 
        // Convert price to cents 
        $itemPriceCents = ($itemPrice*100); 
        $currency = $this->CI->config->item('stripe_currency'); 
         
        try { 
            // Charge a credit or a debit card 
            $charge = \Stripe\Charge::create(array( 
                'customer' => $customerId, 
                'amount'   => $itemPriceCents, 
                'currency' => $currency, 
                'description' => $itemName, 
                'metadata' => array( 
                    'order_id' => $orderID 
                ) 
            )); 
             
            // Retrieve charge details 
            $chargeJson = $charge->jsonSerialize(); 
            return $chargeJson; 
        }catch(Exception $e) { 
            $this->api_error = $e->getMessage(); 
            return false; 
        } 
    } 


       
    function createToken($custemail, $itemName, $itemPrice, $custid,$price='',$success_url='OperatorAdmin/PaymentSuccess',$cancel_url='OperatorAdmin/PaymentCancel'){ 
        // Convert price to cents 
        $itemPriceCents = ($itemPrice*100); 
        $currency = $this->CI->config->item('stripe_currency'); 
         
        try { 

            $session = \Stripe\Checkout\Session::create([
                'customer_email' => $custemail,
                'payment_method_types' => ['card'],
                'client_reference_id'=> $custid,
                'line_items' => [[
				'price'=>$price,
                //  'name' => "ssss",//$itemName,
                  'description' => 'every 3 aircraft',
                  //'images' => ['https://example.com/t-shirt.png'],
              //    'amount' => $itemPriceCents,
                //  'currency' => $currency,
                  'quantity' => 1
                ]],
				'mode' => 'subscription',
				'success_url' => base_url().$success_url.'?verify_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => base_url().$cancel_url,
              ]);
             
            // Retrieve session details 
            $session = $session->jsonSerialize(); 
			 // var_dump($session);die;
            return $session; 
        }catch(Exception $e) { 
            $this->api_error =  $e->getMessage(); 
            return false; 
        } 
    } 

	

    
    function FullfillCheckout($dateFrom){ 
        // Convert price to cents 
         
        try { 

            $events = \Stripe\Event::all([
                'type' => 'checkout.session.completed',
                'created' => [
                  // Check for events created in the last 6 hours.
                  'gte' => time() - 6 * 60 * 60,
                ],
              ]);

              $results = array();
              foreach ($events->autoPagingIterator() as $event) {
                $session = $event->data->object;
                $results[] = $session;
              }
            return $results; 
        }catch(Exception $e) { 
            $this->api_error =  $e->getMessage(); 
            return false; 
        } 
    } 

		public function webhookResponse()
		{
				
			}
	
	}