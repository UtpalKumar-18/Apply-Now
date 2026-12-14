# ApplyNow – Online Application Portal

## Technologies
HTML, CSS, JavaScript, jQuery, PHP and Docker.

## Features
- General application form for courses, jobs, internships, scholarships and events.
- Responsive design.
- Client-side validation using JavaScript and jQuery.
- Server-side validation using PHP.
- Displays the submitted details on a formatted result page.

## Run locally
Install PHP, open this folder in a terminal and run:

```bash
php -S localhost:8000
```

Visit http://localhost:8000.

## Deploy on Render
1. Create a GitHub repository and upload all project files.
2. Open https://dashboard.render.com/.
3. Select New + → Web Service.
4. Connect the GitHub repository.
5. Select Docker as the runtime.
6. Keep Dockerfile Path as `./Dockerfile`.
7. Create the service and wait for the deployment to finish.
8. Open the `onrender.com` URL shown on the Render dashboard.

The form displays the submitted information but does not save it permanently in a database.
