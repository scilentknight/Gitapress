document.addEventListener("DOMContentLoaded", function () {
  const testimonials = document.querySelectorAll(".testimonial-card blockquote p");

  testimonials.forEach(function (p) {
    const fullHTML = p.innerHTML.trim(); // Use innerHTML instead of innerText
    const textWithoutTags = p.textContent.trim(); // For word counting
    const words = textWithoutTags.split(/\s+/);

    if (words.length > 30) {
      // Find where to split while preserving HTML
      const splitPoint = findSplitPoint(fullHTML, 30);
      const shortHTML = fullHTML.substring(0, splitPoint);
      const remainingHTML = fullHTML.substring(splitPoint);

      const spanShort = document.createElement("span");
      spanShort.className = "short-text";
      spanShort.innerHTML = shortHTML + " "; // Use innerHTML

      const spanRemaining = document.createElement("span");
      spanRemaining.className = "remaining-text d-none";
      spanRemaining.innerHTML = remainingHTML; // Use innerHTML

      const toggleBtn = document.createElement("button");
      toggleBtn.className = "btn btn-link p-0 text-primary read-more-btn";
      toggleBtn.innerText = "Read more";

      toggleBtn.addEventListener("click", function () {
        const isHidden = spanRemaining.classList.contains("d-none");
        spanRemaining.classList.toggle("d-none");
        toggleBtn.innerText = isHidden ? "Read less" : "Read more";
      });

      p.innerHTML = ""; // Clear existing content
      p.appendChild(spanShort);
      p.appendChild(spanRemaining);
      p.appendChild(toggleBtn);
    }
  });
});

// Helper function to split HTML while preserving tags
function findSplitPoint(html, wordLimit) {
  const tempDiv = document.createElement("div");
  tempDiv.innerHTML = html;
  let wordCount = 0;
  let splitIndex = 0;

  const walkNodes = (node) => {
    if (wordCount >= wordLimit) return;
    if (node.nodeType === Node.TEXT_NODE) {
      const words = node.textContent.trim().split(/\s+/);
      if (wordCount + words.length <= wordLimit) {
        wordCount += words.length;
      } else {
        // Find exact position to split
        const remainingWords = wordLimit - wordCount;
        const splitPos = node.textContent.split(/\s+/, remainingWords).join(" ").length;
        splitIndex += splitPos;
        wordCount = wordLimit;
      }
    } else if (node.nodeType === Node.ELEMENT_NODE) {
      for (let child of node.childNodes) {
        if (wordCount >= wordLimit) break;
        walkNodes(child);
      }
    }
  };

  walkNodes(tempDiv);
  return splitIndex;
}