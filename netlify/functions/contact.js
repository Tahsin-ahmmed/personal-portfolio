const nodemailer = require("nodemailer");

exports.handler = async (event, context) => {
  // Only allow POST requests
  if (event.httpMethod !== "POST") {
    return {
      statusCode: 405,
      body: JSON.stringify({ error: "Method not allowed" }),
    };
  }

  try {
    const { name, email, subject, message } = JSON.parse(event.body);

    // Validation
    const errors = [];

    if (!name || name.trim() === "") {
      errors.push("Full name is required");
    }

    if (!email || email.trim() === "") {
      errors.push("Email is required");
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errors.push("Valid email is required");
    }

    if (!message || message.trim() === "") {
      errors.push("Message is required");
    }

    if (errors.length > 0) {
      return {
        statusCode: 400,
        body: JSON.stringify({ success: false, errors }),
      };
    }

    // Create transporter for Gmail
    // You'll need to set up environment variables: GMAIL_EMAIL and GMAIL_PASSWORD
    // Gmail password should be an App Password (not your regular password)
    const transporter = nodemailer.createTransport({
      service: "gmail",
      auth: {
        user: process.env.GMAIL_EMAIL,
        pass: process.env.GMAIL_PASSWORD,
      },
    });

    // Email template
    const emailBody = `
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 5px; }
            .header { background: #d4af37; color: white; padding: 15px; border-radius: 5px 5px 0 0; }
            .content { background: white; padding: 20px; border-radius: 0 0 5px 5px; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #d4af37; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Contact Form Submission</h2>
            </div>
            <div class='content'>
                <div class='field'>
                    <span class='label'>From:</span><br>
                    ${escapeHtml(name)} (${escapeHtml(email)})
                </div>
                ${subject ? `<div class='field'>
                    <span class='label'>Subject:</span><br>
                    ${escapeHtml(subject)}
                </div>` : ""}
                <div class='field'>
                    <span class='label'>Message:</span><br>
                    ${escapeHtml(message).replace(/\n/g, "<br>")}
                </div>
            </div>
        </div>
    </body>
    </html>
    `;

    // Send email
    await transporter.sendMail({
      from: process.env.GMAIL_EMAIL,
      to: process.env.CONTACT_EMAIL || "tahsinahmmed222@gmail.com",
      replyTo: email,
      subject: subject ? `New Contact: ${subject}` : "New Contact Form Submission",
      html: emailBody,
    });

    return {
      statusCode: 200,
      body: JSON.stringify({
        success: true,
        message: "Email sent successfully!",
      }),
    };
  } catch (error) {
    console.error("Error:", error);
    return {
      statusCode: 500,
      body: JSON.stringify({
        success: false,
        error: "Failed to send email. Please try again later.",
      }),
    };
  }
};

function escapeHtml(text) {
  const map = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;",
  };
  return text.replace(/[&<>"']/g, (m) => map[m]);
}
