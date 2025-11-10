// Function to generate HTTP Dog image based on status code
function generateDog() {
    // Get the HTTP code from input field
    const code = document.getElementById("codeInput").value.trim();
    const result = document.getElementById("dogResult");
  
    // Validate input - check if it's not empty and is a number
    if (code === "" || isNaN(code)) {
      result.innerHTML = "<p>Please enter a valid HTTP code 🐾</p>";
      return;
    }
  
    // Construct URL for HTTP Dog API
    const url = `https://http.dog/${code}.jpg`;
    
    // Display the dog image with error handling for invalid codes
    result.innerHTML = `
      <img src="${url}" alt="HTTP Dog ${code}" 
           onerror="this.src='https://http.dog/404.jpg'">
      <p>HTTP Status: ${code}</p>
    `;
}