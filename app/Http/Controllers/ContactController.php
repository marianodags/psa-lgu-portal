<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $faqs = [
            [
                'question' => 'How do I find my LGU\'s submission link?',
                'answer' => 'Visit the LGU Directory page and search for your LGU by name, or filter by region and province. Each LGU has a "Go to Submission" button that will redirect you to your assigned Google Drive or Google Forms link.'
            ],
            [
                'question' => 'What if my LGU doesn\'t have a submission link?',
                'answer' => 'If your LGU shows "Submission link not yet available," it means the PSA has not yet assigned a link for the current submission program. Please check back later or contact your PSA regional office for assistance.'
            ],
            [
                'question' => 'What happens if I submit after the deadline?',
                'answer' => 'Late submissions will be marked as "Overdue." While you can still submit, it may affect your LGU\'s compliance rating. We strongly recommend submitting well before the deadline.'
            ],
            [
                'question' => 'My submission was returned for revision. What should I do?',
                'answer' => 'Check the remarks provided by the PSA reviewer. They will specify what needs to be corrected or what documents are missing. Make the necessary changes and resubmit through the same link.'
            ],
            [
                'question' => 'Can I submit documents in person or via email?',
                'answer' => 'No, all submissions must be made through the assigned Google Drive or Google Forms link. This ensures proper tracking and processing. Do not send documents via email or in person unless specifically instructed by the PSA.'
            ],
            [
                'question' => 'How do I know if my submission was accepted?',
                'answer' => 'You can check your submission status in the LGU Directory. An "Accepted" status means your submission is complete and verified. You may also receive email confirmation from the PSA.'
            ],
            [
                'question' => 'What if I have technical issues with the Google Drive/Forms link?',
                'answer' => 'First, try accessing the link from a different browser or device. If the issue persists, contact the PSA support team at lgu-submissions@psa.gov.ph with details of the issue and your LGU name.'
            ],
        ];

        return view('contact', compact('faqs'));
    }

    public function send(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'lgu' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // In a real application, you would send an email or store the message
        // For now, we'll just show a success message
        return back()->with('success', 'Your message has been sent successfully. We will respond within 2 business days.');
    }
}