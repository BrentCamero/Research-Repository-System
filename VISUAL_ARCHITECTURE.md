# Visual Architecture Diagrams

## System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                         FRONTEND                                 │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  resources/views/research/proposal.blade.php            │  │
│  │                                                          │  │
│  │  Form Fields:                                          │  │
│  │  ├─ Title input                                         │  │
│  │  ├─ Abstract textarea                                   │  │
│  │  ├─ Members textarea                                    │  │
│  │  ├─ Smart Tag Selector Component                        │  │
│  │  │  (x-smart-tag-selector)                             │  │
│  │  │  └─ Real-time tag warnings                          │  │
│  │  ├─ Similarity Check Modal Component                    │  │
│  │  │  (x-similarity-check-modal)                         │  │
│  │  │  └─ Form interceptor JavaScript                     │  │
│  │  │     └─ AJAX request handler                         │  │
│  │  └─ Submit Button                                       │  │
│  └──────────────────────────────────────────────────────────┘  │
│           │                                              ▲      │
│           │ Form submit (intercepted)                  │        │
│           ▼ Prevent default                           │        │
│  ┌──────────────────────────────────────────┐          │        │
│  │  JavaScript Event Handler                │          │        │
│  │  ├─ Get form data                       │          │        │
│  │  ├─ Show modal + spinner                │          │        │
│  │  ├─ POST to /api/research/check-...    │          │        │
│  │  ├─ Handle response                     │          │        │
│  │  └─ Render results dynamically          │          │        │
│  │     ├─ displaySimilarityResults()       │          │        │
│  │     └─ Event listeners:                 │          │        │
│  │        ├─ Submit Anyway → submit()     │          │        │
│  │        ├─ Change Tags → close()        │          │        │
│  │        └─ Cancel → close()             │          │        │
│  └────────────┬────────────────────────────┘          │        │
└───────────────┼──────────────────────────────────────┼────────┘
                │                                      │
              AJAX                                   Response
                │                                      │
┌───────────────┼──────────────────────────────────────┼────────┐
│               ▼                                      ▲        │
│  ┌──────────────────────────────────────────┐       │        │
│  │         API ROUTE                        │       │        │
│  │  POST /api/research/check-similarity    │       │        │
│  │                                          │       │        │
│  │  • Auth middleware                       │       │        │
│  │  • CSRF protection                       │       │        │
│  │  • Validates input (title, abstract,...)│       │        │
│  └──────────────────────┬───────────────────┘       │        │
│                         │                           │        │
│  ┌──────────────────────▼─────────────────────┐     │        │
│  │  ResearchController::checkSimilarity()     │     │        │
│  │                                            │     │        │
│  │  ├─ Validate request data                │     │        │
│  │  ├─ Instantiate SmartTagService          │     │        │
│  │  ├─ Call getComprehensiveSimilarityCheck │     │        │
│  │  └─ Return JSON response                 │     │        │
│  └──────────────────────┬─────────────────────┘     │        │
│                         │                           │        │
│  ┌──────────────────────▼──────────────────────────┐│        │
│  │  SmartTagService::getComprehensiveSimilarityCheck││        │
│  │                                                 ││        │
│  │  ├─ analyzeTitle()                             ││        │
│  │  │  ├─ Compare words with existing papers      ││        │
│  │  │  ├─ Calculate uniqueness percentage         ││        │
│  │  │  └─ Return: uniqueness%, status, feedback   ││        │
│  │  │                                             ││        │
│  │  ├─ analyzeTagCombination()                    ││        │
│  │  │  ├─ Get individual tag stats               ││        │
│  │  │  ├─ Count exact combination matches         ││        │
│  │  │  └─ Return: stats, popularity, percentage   ││        │
│  │  │                                             ││        │
│  │  ├─ analyzeAbstract()                          ││        │
│  │  │  ├─ Check keyword overlap                  ││        │
│  │  │  ├─ Identify unique keywords               ││        │
│  │  │  └─ Return: overlap%, status, keywords      ││        │
│  │  │                                             ││        │
│  │  ├─ findSimilarPapersWithDetailedAnalysis()   ││        │
│  │  │  ├─ Query database for matching papers      ││        │
│  │  │  ├─ Calculate similarity for each          ││        │
│  │  │  └─ Return: up to 5 papers with metrics     ││        │
│  │  │                                             ││        │
│  │  └─ calculateOverallRisk()                     ││        │
│  │     ├─ Combine all metrics (weighted)          ││        │
│  │     ├─ Calculate risk percentage               ││        │
│  │     └─ Return: level, %, message               ││        │
│  │                                                 ││        │
│  │     Returns JSON with all analysis sections    │└────┐   │
│  └──────────────────────────────────────────────────────┼─┘   │
│                             BACKEND                    │      │
└──────────────────────────────────────────────────────────────┘
```

## Data Flow Diagram

```
STUDENT'S RESEARCH PROPOSAL
├─ Title: "Effects of Sleep on Online Students"
├─ Abstract: [200-300 words]
├─ Tags: [1, 3, 5]
└─ Members: [Student 1, Student 2]
     │
     ▼ (Click Submit)
┌─────────────────────────────────────────┐
│  INTERCEPTOR                            │
│  Prevent form submission                │
│  Extract form data                      │
│  Show modal with spinner                │
└────────────┬────────────────────────────┘
             │
             ▼ AJAX POST
    /api/research/check-similarity
             │
             ▼
┌──────────────────────────────────────────────┐
│ SmartTagService Analysis                     │
│                                              │
│ 1. TITLE ANALYSIS                           │
│    └─ Compare "Effects of Sleep on          │
│       Online Students" with 50 papers        │
│       Result: 92% unique                    │
│                                              │
│ 2. TAG ANALYSIS                             │
│    └─ Check tags [1,3,5] usage              │
│       Tag 1: 15 papers (30%)                │
│       Tag 3: 12 papers (24%)                │
│       Tag 5: 10 papers (20%)                │
│       Combination: 8 papers (16%)           │
│                                              │
│ 3. ABSTRACT ANALYSIS                        │
│    └─ Check "online learning", "distance"   │
│       overlap with similar papers           │
│       Result: 15% overlap                   │
│                                              │
│ 4. FIND SIMILAR PAPERS                      │
│    └─ Query papers with tags 1, 3, 5        │
│       Results: 3 papers found               │
│                                              │
│ 5. CALCULATE RISK                           │
│    └─ Title: 30pts - 0 = 30pts              │
│       Abstract: 30pts - 0 = 30pts           │
│       Tags: 40pts - 20 = 20pts              │
│       Total: 80/100 = 30% MEDIUM            │
└────────────┬─────────────────────────────────┘
             │
             ▼ JSON Response
┌──────────────────────────────────────────────┐
│ MODAL DISPLAYS RESULTS                       │
│                                              │
│ ✅ TITLE: 92% unique (Excellent)             │
│                                              │
│ 🏷️ TAGS: 16% usage (Medium popularity)      │
│                                              │
│ 📄 ABSTRACT: 15% overlap (Excellent)         │
│                                              │
│ 🔍 SIMILAR PAPERS: 3 found                   │
│    1. Sleep Patterns (100%)                 │
│    2. Rest & Learning (67%)                 │
│    3. Academic Sleep (100%)                 │
│                                              │
│ 📊 OVERALL RISK: MEDIUM (30%)               │
│    "Some overlap, but unique focus"         │
└────────────┬─────────────────────────────────┘
             │
             ▼ Student Decision
     ┌───────┴───────────┬───────────┐
     │                   │           │
     ▼                   ▼           ▼
  CANCEL            CHANGE TAGS   SUBMIT ANYWAY
     │                   │           │
     ▼                   ▼           ▼
Modal closes      Modal closes   Remove interceptor
Stay on form      Edit tags      Submit form
                  Try again        │
                                   ▼
                         ┌──────────────────┐
                         │ Form Submission  │
                         ├──────────────────┤
                         │ Create research  │
                         │ paper record     │
                         │                  │
                         │ Attach tags      │
                         │                  │
                         │ Create tag       │
                         │ submission with  │
                         │ metrics          │
                         │                  │
                         │ Notify teachers  │
                         │                  │
                         │ Redirect to      │
                         │ research.index   │
                         └──────────────────┘
```

## Database Query Pattern

```
INPUT: title, abstract, tag_ids
       "Effects of Sleep...", "This study...", [1, 3, 5]
       │
       ▼
1. GET APPROVED PAPERS (for comparison)
   SELECT * FROM research_papers 
   WHERE school_id = ? AND status = 'approved'
   Result: [paper1, paper2, ..., paper50]
       │
       ├─── TITLE ANALYSIS
       │    └─ Compare each paper title word by word
       │       Result: 92% unique
       │
       ├─── TAG ANALYSIS
       │    └─ SELECT COUNT(*) FROM research_tags
       │       WHERE tag_id IN (1, 3, 5)
       │       GROUP BY tag_id
       │       Result: [15, 12, 10]
       │    └─ SELECT COUNT(*) FROM research_tags rt
       │       WHERE rt.research_paper_id IN (...)
       │       AND rt.tag_id IN (1, 3, 5)
       │       GROUP BY research_paper_id
       │       HAVING COUNT(*) = 3
       │       Result: 8 papers
       │
       ├─── ABSTRACT ANALYSIS
       │    └─ For each similar paper:
       │       Compare abstract words
       │       Result: 15% overlap
       │
       └─── SIMILAR PAPERS
            └─ SELECT * FROM research_papers
               WHERE id IN (
                 SELECT DISTINCT research_paper_id
                 FROM research_tags
                 WHERE tag_id IN (1, 3, 5)
               )
               Result: 5 papers with matching tags
       │
       ▼
COMBINE & SCORE ALL METRICS
       │
       ▼
RETURN JSON RESPONSE
```

## Request/Response Flow

```
CLIENT REQUEST
┌──────────────────────────────────┐
│ POST /api/research/check-...     │
│ Headers:                         │
│  - X-CSRF-TOKEN: abc123         │
│  - Content-Type: application/json│
│  - Authorization: Bearer token   │
│                                  │
│ Body:                            │
│ {                                │
│   "title": "Effects of Sleep...",│
│   "abstract": "This study...",   │
│   "tag_ids": [1, 3, 5]           │
│ }                                │
└──────────────────────────────────┘
           │
           ▼
    [VALIDATION]
    ├─ Auth? ✓
    ├─ CSRF? ✓
    ├─ Title required? ✓
    ├─ Abstract required? ✓
    └─ Tag IDs array? ✓
           │
           ▼
    [PROCESSING]
    ├─ analyzeTitle()
    ├─ analyzeTagCombination()
    ├─ analyzeAbstract()
    ├─ findSimilarPapers()
    └─ calculateOverallRisk()
           │
           ▼
SERVER RESPONSE
┌────────────────────────────────────────┐
│ HTTP 200 OK                            │
│ Content-Type: application/json         │
│                                        │
│ {                                      │
│   "success": true,                     │
│   "data": {                            │
│     "title": {                         │
│       "value": "Effects of Sleep...",  │
│       "uniqueness_percentage": 92,     │
│       "status": "excellent",           │
│       "feedback": "Very different..."  │
│     },                                 │
│     "tags": {                          │
│       "selected_tags": ["Health"...],  │
│       "usage_count": 8,                │
│       "combination_percentage": 16,    │
│       "tag_stats": [...]               │
│     },                                 │
│     "abstract": {                      │
│       "keyword_overlap": 15,           │
│       "status": "excellent",           │
│       "unique_keywords": [...],        │
│       "feedback": "Unique focus..."    │
│     },                                 │
│     "similar_papers": [                │
│       {                                │
│         "title": "Sleep Patterns...",  │
│         "author": "John Doe",          │
│         "year": 2022,                  │
│         "tag_similarity_percentage":100│
│         "risk_level": "high"           │
│       },                               │
│       ...                              │
│     ],                                 │
│     "overall_risk": {                  │
│       "level": "MEDIUM",               │
│       "percentage": 30,                │
│       "message": "Some overlap but..." │
│     }                                  │
│   }                                    │
│ }                                      │
└────────────────────────────────────────┘
           │
           ▼
    [RENDER MODAL]
    ├─ Hide loading spinner
    ├─ Display results sections
    ├─ Show buttons (Cancel, Change Tags, Submit)
    └─ Setup event listeners
```

## Component Tree

```
x-app-layout
└─ <div> proposal form page
   ├─ Sidebar navigation
   ├─ Page header
   ├─ Form
   │  ├─ Title input
   │  ├─ Abstract textarea
   │  ├─ Members textarea
   │  │
   │  ├─ x-smart-tag-selector
   │  │  ├─ Instructions
   │  │  ├─ Selected tags display
   │  │  ├─ Tag selection grid
   │  │  │  └─ Checkbox for each tag
   │  │  ├─ Real-time feedback section
   │  │  │  ├─ Alert (colored)
   │  │  │  ├─ Tag stats
   │  │  │  └─ Similar papers button
   │  │  ├─ Similar papers section
   │  │  │  └─ Paper list
   │  │  └─ <script> tag selector logic
   │  │
   │  ├─ x-similarity-check-modal
   │  │  ├─ Modal overlay
   │  │  ├─ Modal header
   │  │  ├─ Modal content
   │  │  │  ├─ Loading state
   │  │  │  ├─ Results state
   │  │  │  │  ├─ Title analysis section
   │  │  │  │  ├─ Tags analysis section
   │  │  │  │  ├─ Abstract analysis section
   │  │  │  │  ├─ Similar papers section
   │  │  │  │  └─ Overall risk section
   │  │  │  └─ Error state
   │  │  ├─ Modal footer
   │  │  │  ├─ Cancel button
   │  │  │  ├─ Change Tags button
   │  │  │  └─ Submit Anyway button
   │  │  └─ <script> form interceptor & modal control
   │  │
   │  ├─ Submit button
   │  └─ Cancel button
   │
   └─ </form>
```

## File Dependencies

```
proposal.blade.php
├─ Includes: x-smart-tag-selector
├─ Includes: x-similarity-check-modal
│
x-smart-tag-selector.blade.php
├─ API: /api/tags/category/topic
├─ API: /api/tags/student-warning
└─ Calls: SmartTagService::getStudentWarning()
│
x-similarity-check-modal.blade.php
├─ API: /api/research/check-similarity
├─ Calls: ResearchController::checkSimilarity()
└─ Uses: SmartTagService::getComprehensiveSimilarityCheck()
│
ResearchController.php
├─ Method: checkSimilarity()
└─ Uses: SmartTagService
│
SmartTagService.php
├─ Method: getComprehensiveSimilarityCheck()
├─ Method: analyzeTitle()
├─ Method: analyzeTagCombination()
├─ Method: analyzeAbstract()
├─ Method: findSimilarPapersWithDetailedAnalysis()
└─ Method: calculateOverallRisk()
│
Database
├─ research_papers (title, abstract, status, school_id)
├─ research_tags (pivot table)
└─ tags (id, name, approved_usage_count)
```

## State Machine

```
FORM STATE MACHINE

         ┌──────────────┐
         │   INITIAL    │
         │   (form      │
         │   editable)  │
         └──────┬───────┘
                │ User fills form
                │ and clicks Submit
                ▼
         ┌──────────────┐
         │   LOADING    │
         │   (modal     │
         │   spinner)   │
         └──────┬───────┘
                │ API processes
                │ (<2 seconds)
                ▼
         ┌──────────────┐
         │   RESULTS    │
         │   (modal     │
         │   displays   │
         │   data)      │
         └──┬───┬───┬───┘
            │   │   │
    Cancel  │   │   │ Submit   Change
    ║       │   │   │ Anyway    Tags
    ║       ▼   │   ▼           │
    ║    ┌────┐│┌────┐          │
    ╚──→ │    ││    │           │
         │ CLS││SUBL│           │
         │ OSE││MIT │           │
         │    ││    │           │
         │    │└────┴───────────┘
         │    │
         │    ▼
         │  ┌──────────┐
         │  │ FORM     │
         │  │ SUBMIT   │
         │  │ → CREATE │
         │  │ PROPOSAL │
         │  └─────┬────┘
         │        │
         │        ▼
         │   ┌─────────────┐
         │   │ REDIRECT TO │
         │   │ research.   │
         │   │ index       │
         │   └─────────────┘
         │
         └──────────────────→ ┌──────────────┐
                             │   INITIAL    │
                             │   (user      │
                             │   can edit   │
                             │   tags and   │
                             │   try again) │
                             └──────────────┘
```

These diagrams show the complete flow of the similarity check modal system!

