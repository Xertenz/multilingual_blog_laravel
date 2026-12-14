<?php

return [
    'title' => 'Contact Us',
    'badge' => 'Communication & Support',
    'subtitle' => 'We welcome your questions, editorial feedback, and suggestions to help improve the platform.',

    'cards' => [
        'email' => [
            'title' => 'Email Address',
            'value' => 'contact@example.com',
            'response' => 'We review incoming messages and typically respond within 24 to 48 business hours.',
        ],
        'editorial' => [
            'title' => 'Editorial Feedback & Corrections',
            'description' => 'If you notice an inaccurate detail or a broken reference in any article or summary, let us know and our team will review and update it.',
        ],
    ],

    'form' => [
        'title' => 'Send a Message',
        'name' => 'Name',
        'name_placeholder' => 'Enter your name',
        'email' => 'Email Address',
        'email_placeholder' => 'name@example.com',
        'subject' => 'Subject',
        'subjects' => [
            'select' => 'Select a subject...',
            'general' => 'General Inquiry',
            'correction' => 'Correction or Broken Link',
            'suggestion' => 'Topic or Content Suggestion',
            'collaboration' => 'Editorial or Media Collaboration',
            'other' => 'Other',
        ],
        'message' => 'Message',
        'message_placeholder' => 'Write the details of your message clearly...',
        'anonymous' => 'Do not link this message to my signed-in account',
        'submit' => 'Send Message',
    ],

    'success_message' => 'Your message has been received. Thank you for reaching out—we will review it and get back to you soon.',
    'error_message' => 'Please check the required fields and fix the errors below.',
    'disclaimer' => 'Note: This form is intended for general inquiries and editorial feedback, not emergency reporting.',
    'privacy_note' => 'Your contact details are used solely to respond to your inquiry in accordance with our Privacy Policy.',
];
