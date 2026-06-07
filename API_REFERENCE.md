# Smart Tagging System - API Reference Guide

## Authentication
All endpoints require authentication (`middleware: 'auth'`)

## Tag Retrieval

### Get Tags by Category
**Endpoint:** `GET /api/tags/category/{category}`

**Parameters:**
- `category` (string): One of `strand`, `topic`, or `methodology`

**Response:**
```json
[
  {
    "id": 1,
    "name": "STEM",
    "category": "strand",
    "usage_count": 5,
    "is_frozen": false
  },
  {
    "id": 2,
    "name": "HUMSS",
    "category": "strand",
    "usage_count": 3,
    "is_frozen": false
  }
]
```

**Usage:**
```javascript
fetch('/api/tags/category/strand')
  .then(r => r.json())
  .then(tags => console.log(tags));
```

---

## Real-Time Feedback

### Get Tag Feedback
**Endpoint:** `POST /api/tags/feedback`

**Request Body:**
```json
{
  "tag_ids": [1, 5, 10]
}
```

**Response:**
```json
{
  "warning_level": "red",
  "count": 7,
  "message": "Alert: Highly researched area",
  "similar_papers": [
    {
      "id": 101,
      "title": "STEM Education in Rural Areas",
      "user": "John Doe",
      "status": "approved"
    },
    {
      "id": 102,
      "title": "STEM Career Paths",
      "user": "Jane Smith",
      "status": "pending"
    }
  ],
  "recommendations": ["Consider alternative topics", "Add unique methodology"]
}
```

**Warning Levels:**
- `green`: 1-2 papers → "Good! Unique combination"
- `yellow`: 3-4 papers → "Note: Becoming common"
- `red`: 5+ papers → "Alert: Highly researched area"

**Usage:**
```javascript
const tags = [1, 5, 10];
fetch('/api/tags/feedback', {
  method: 'POST',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({tag_ids: tags})
})
.then(r => r.json())
.then(feedback => {
  console.log(feedback.warning_level); // green/yellow/red
  console.log(feedback.similar_papers);
});
```

---

## Teacher Analytics

### Get Heat Map Data
**Endpoint:** `GET /api/tags/heatmap`

**Response:**
```json
{
  "strands": [
    {
      "id": 1,
      "name": "STEM",
      "count": 15
    },
    {
      "id": 2,
      "name": "HUMSS",
      "count": 8
    }
  ],
  "topics": [
    {
      "id": 10,
      "name": "Health & Wellness",
      "count": 12
    },
    {
      "id": 11,
      "name": "Technology & Innovation",
      "count": 18
    }
  ]
}
```

**Color Coding:**
- Green: 0-2 papers
- Yellow: 3-5 papers
- Orange: 6-10 papers
- Red: 10+ papers

---

### Get School Conflicts (Teacher Only)
**Endpoint:** `GET /api/tags/conflicts`

**Response:**
```json
[
  {
    "research_paper_id": 101,
    "title": "STEM Education Research",
    "user_name": "John Doe",
    "tags": ["STEM", "Health & Wellness", "Survey Research"],
    "submitted_at": "2024-12-05 09:30:00",
    "conflict_count": 3,
    "similar_papers": [
      {
        "id": 100,
        "title": "Similar Research",
        "user": "Jane Smith"
      }
    ]
  }
]
```

---

### Get Analytics Trends (Teacher Only)
**Endpoint:** `GET /api/analytics/trends`

**Response:**
```json
{
  "weekly_trends": [
    {
      "combination": "STEM + Health",
      "count": 4
    },
    {
      "combination": "HUMSS + Technology",
      "count": 2
    }
  ],
  "semester_trends": [
    {
      "combination": "STEM + Technology",
      "count": 12
    },
    {
      "combination": "HUMSS + Culture",
      "count": 8
    }
  ],
  "opportunities": [
    {
      "combination": "ABM + Agriculture",
      "count": 0
    },
    {
      "combination": "TVL + Environment",
      "count": 1
    }
  ],
  "saturated_combinations": [
    {
      "combination": "STEM + Technology + Data Analysis",
      "count": 15
    }
  ]
}
```

---

## Teacher Controls

### Freeze Tag Combination (Teacher Only)
**Endpoint:** `POST /api/tags/freeze`

**Request Body:**
```json
{
  "tag_ids": [1, 5, 10],
  "restriction_level": "warning",
  "reason": "Too many similar submissions"
}
```

**Restriction Levels:**
- `warning`: Show warning but allow submission
- `restricted`: Show strong warning, allow with override
- `hidden`: Don't show to students at all

**Response:**
```json
{
  "success": true,
  "frozen_combination_id": 42,
  "message": "Tag combination frozen successfully"
}
```

---

### Unfreeze Tag Combination (Teacher Only)
**Endpoint:** `POST /api/tags/unfreeze`

**Request Body:**
```json
{
  "frozen_combination_id": 42
}
```

**Response:**
```json
{
  "success": true,
  "message": "Tag combination unfrozen successfully"
}
```

---

## Implementation Examples

### Student Form Integration
```blade
<form method="POST" action="/research">
  @csrf
  <input type="text" name="title" required>
  
  <!-- Smart Tag Selector Component -->
  <x-smart-tag-selector />
  
  <button type="submit">Submit</button>
</form>
```

### Real-Time Feedback Handler
```javascript
document.querySelectorAll('[data-tag-select]').forEach(input => {
  input.addEventListener('change', async () => {
    const selectedTags = getSelectedTags();
    const response = await fetch('/api/tags/feedback', {
      method: 'POST',
      body: JSON.stringify({tag_ids: selectedTags}),
      headers: {'Content-Type': 'application/json'}
    });
    
    const feedback = await response.json();
    updateFeedbackDisplay(feedback);
  });
});
```

### Teacher Dashboard Integration
```blade
<div class="teacher-dashboard">
  <h2>Conflict Detection</h2>
  <x-conflict-detection-dashboard />
  
  <h2>Topic Distribution</h2>
  <x-topic-heat-map />
  
  <h2>Research Trends</h2>
  <x-trend-analytics />
</div>
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

### 403 Forbidden (Teacher-only endpoint)
```json
{
  "message": "Unauthorized"
}
```

### 422 Validation Error
```json
{
  "message": "Invalid tag IDs",
  "errors": {
    "tag_ids": ["The tag_ids field is required"]
  }
}
```

---

## Rate Limiting
No explicit rate limiting, but recommend caching feedback responses on client side for better UX.

## Caching Strategy
- Heatmap data: Cache for 1 hour
- Tag lists: Cache for 24 hours
- Feedback: No caching (real-time required)
- Trends: Cache for 1 hour

## Database Indexes
All endpoints are optimized with the following indexes:
- `tags.category` - For category queries
- `tags.is_frozen` - For freeze checks
- `research_tags.tag_id` - For tag lookups
- `research_tags.research_paper_id` - For paper lookups
- `research_tag_submissions.research_paper_id` - For conflict detection
- `research_tag_submissions.created_at` - For 24-hour window queries
