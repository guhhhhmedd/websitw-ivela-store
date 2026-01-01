<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<body class="bg-white">
  <section class="py-16 px-6 md:px-12">
    <div class="max-w-5xl mx-auto text-center">
      <h2 class="text-3xl font-bold text-gray-800 mb-4">Contact Us</h2>
      <p class="text-gray-600 mb-12">Have questions or want to work with us? Fill out the form and your message will be sent via WhatsApp.</p>

      <form id="contactForm" onsubmit="sendToWhatsApp(); return false;" class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-8 rounded-2xl shadow-md">
        <div class="flex flex-col">
          <label for="name" class="text-sm font-medium text-gray-700 mb-2">Name</label>
          <input type="text" id="name" class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your name" required>
        </div>
        <div class="flex flex-col">
          <label for="email" class="text-sm font-medium text-gray-700 mb-2">Email</label>
          <input type="email" id="email" class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="you@example.com" required>
        </div>
        <div class="md:col-span-2 flex flex-col">
          <label for="message" class="text-sm font-medium text-gray-700 mb-2">Message</label>
          <textarea id="message" rows="5" class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Write your message here..." required></textarea>
        </div>
        <div class="md:col-span-2 text-right">
          <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-300">
            Send Message via WhatsApp
          </button>
        </div>
      </form>
    </div>
  </section>

  <script>
    function sendToWhatsApp() {
      const name = document.getElementById("name").value;
      const email = document.getElementById("email").value;
      const message = document.getElementById("message").value;

      const phoneNumber = "6281360325181"; 
      const url = `https://wa.me/${phoneNumber}?text=` +
        encodeURIComponent(`Halo, saya ${name} (${email}) ingin menyampaikan pesan:\n\n${message}`);

      window.open(url, '_blank');
    }
  </script>
</body>
</html>
