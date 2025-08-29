#  API Endpoints Documentation

- This document explains all available API endpoints for the **Event Management Backend project.

 

# Authentication

- POST /api/v1/register → Register a new user

- POST /api/v1/login → Login user

- POST /api/v1/logout → Logout

 # Events

- GET /api/v1/events → List all events

- GET /api/v1/events/{id} → Event details

- POST /api/v1/events → Add new event

- PUT /api/v1/events/{id} → Update event

- DELETE /api/v1/events/{id} → Delete event

# Speakers

- GET /api/v1/speakers → List all speakers

- POST /api/v1/speakers → Add a new speaker

- GET /api/v1/speakers/{id} → Speaker details

##  Notes
- All responses are in **JSON** format.  
- `{id}` should be replaced with the actual resource ID.  
- Some endpoints may require **authentication (login first)**.  
- You can test APIs using **Postman, Insomnia, or Axios** in frontend.  
-