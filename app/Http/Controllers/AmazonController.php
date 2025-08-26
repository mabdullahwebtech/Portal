<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AmazonController extends Controller
{
    public function handle(Request $request)
    {
        // Handle GET request (show form)
        if ($request->isMethod('get')) {
            return view('amazon');
        }
        
        // Handle POST request (send email)
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipients' => 'required|string'
        ]);
        
        $subject = htmlspecialchars($validated['subject']);
        $message = htmlspecialchars($validated['message']);
        $recipients = explode(',', $validated['recipients']);
        
        $successCount = 0;
        $headers = "From: Star <star@getgiveawayproducts.com>\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        foreach ($recipients as $email) {
            $email = trim(filter_var($email, FILTER_SANITIZE_EMAIL));
            
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                if (mail($email, $subject, $message, $headers)) {
                    $successCount++;
                }
            }
        }
        
        return back()->with('success', "Email sent successfully to $successCount recipients!");
    }
}