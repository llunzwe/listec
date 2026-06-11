
<?php

$message = strtolower(trim($_POST['message'] ?? ''));

function getBotReply($message)
{

    if (
        strpos($message,'hello') !== false ||
        strpos($message,'hi') !== false ||
        strpos($message,'hey') !== false
    ){
        return "Hello and welcome to LISTEC. How can I assist you today regarding courses, admissions, accreditation, online learning or registration?";
    }

    if (
        strpos($message,'listec') !== false ||
        strpos($message,'about') !== false ||
        strpos($message,'who are you') !== false
    ){
        return "LISTEC (Limpopo Institute of Science and Technology) is a private higher education and skills development institution located in Polokwane, Limpopo.

The institution offers career-focused programmes in Business, Engineering, Health Sciences, Social Sciences and Technical Skills training.

LISTEC focuses on practical learning, industry-relevant education and student development through both campus-based and online learning opportunities.";
    }

    if (
        strpos($message,'course') !== false ||
        strpos($message,'programme') !== false ||
        strpos($message,'program') !== false
    ){
        return "LISTEC offers programmes in:

• Business Management N4-N6
• Financial Management N4-N6
• Public Management N4-N6
• Human Resource Management
• Bookkeeping

Engineering:
• Electrical Engineering N4-N6
• Mechanical Engineering N4-N6
• Computer Technician
• Electrician

Health Sciences:
• Health Promotion Officer
• Home Based Care
• Occupational Health and Safety
• Social Auxiliary Work

Social Sciences:
• Early Childhood Development (ECD)
• Paralegal

Somatology:
• Beauty Therapy
• Hair Dressing";
    }

    if (
        strpos($message,'apply') !== false ||
        strpos($message,'application') !== false ||
        strpos($message,'register') !== false
    ){
        return "To apply at LISTEC:

1. Choose your preferred programme.
2. Complete the online application form.
3. Upload required supporting documents.
4. Submit your application.
5. Await confirmation from admissions.

Both Online Learning and On-Campus study options are available for selected programmes.";
    }

    if (
        strpos($message,'online') !== false ||
        strpos($message,'distance') !== false
    ){
        return "Yes. LISTEC offers both online and campus-based learning options for selected programmes, giving students flexibility while still receiving academic support and learning materials.";
    }

    if (
        strpos($message,'accredit') !== false
    ){
        return "LISTEC states that it is registered with the Department of Higher Education and Training (DHET) and accredited through the Quality Council for Trades and Occupations (QCTO) for approved programmes. Students should always verify programme-specific accreditation with admissions before registering.";
    }

    if (
        strpos($message,'contact') !== false ||
        strpos($message,'phone') !== false ||
        strpos($message,'email') !== false
    ){
        return "Contact LISTEC:

Phone: +27 15 001 0813
WhatsApp: +27 67 499 3195
Email: info@listec.co.za

Campus:
25 Grobler Street
Office 47/48 First Floor
Palm Centre
Polokwane
0699";
    }

    if (
        strpos($message,'fee') !== false ||
        strpos($message,'cost') !== false ||
        strpos($message,'price') !== false
    ){
        return "Course fees differ depending on the qualification and study mode. Please contact the admissions department for the latest fee structure and payment options.";
    }

    return "Thank you for your question.

LISTEC offers accredited career-focused programmes in Business, Engineering, Health Sciences, Social Sciences and Technical Skills development.

You can ask me about:
• Courses
• Applications
• Registration
• Accreditation
• Online Learning
• Contact Information";
}

echo getBotReply($message);
?>