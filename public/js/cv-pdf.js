
// document.addEventListener('livewire:initialized', () => {
//     // Listen for the download event
//     Livewire.on('download-pdf', () => {
//         // Create a clone of the CV content
//         const originalElement = document.getElementById('cv-content');
//         const element = originalElement.cloneNode(true);

//         // Apply PDF-specific styles
//         element.classList.add('pdf-mode');

//         // Create a temporary container
//         const tempContainer = document.createElement('div');
//         tempContainer.style.position = 'fixed';
//         tempContainer.style.left = '-9999px';
//         tempContainer.appendChild(element);
//         document.body.appendChild(tempContainer);

//         const options = {
//             margin: [10, 10, 10, 10], // [atas, kiri, bawah, kanan]
//             filename: 'cv-ats.pdf',
//             image: {
//                 type: 'jpeg',
//                 quality: 0.98
//             },
//             html2canvas: {
//                 scale: 2,
//                 useCORS: true,
//                 logging: false,
//                 backgroundColor: '#ffffff'
//             },
//             jsPDF: {
//                 unit: 'mm',
//                 format: 'a4',
//                 orientation: 'portrait'
//             }
//         };


//         // Generate and download PDF
//         html2pdf()
//             .set(options)
//             .from(element)
//             .save()
//             .then(() => {
//                 // Clean up
//                 document.body.removeChild(tempContainer);
//             })
//             .catch(error => {
//                 console.error('PDF generation failed:', error);
//                 document.body.removeChild(tempContainer);
//             });
//     });
// });


document.addEventListener('livewire:initialized', () => {
    // Listen for the download event
    Livewire.on('download-pdf', () => {
        // Show loading message
        console.log('Generating PDF...');
        // PDF akan di-generate dan download otomatis melalui server
    });
});

