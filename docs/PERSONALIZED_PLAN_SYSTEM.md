# 🥋 Tai Chi — Personalized 30-Day Workout Plan System
### How It Works (Developer & Admin Guide)

---

## 📖 What Is This System?

When a user signs up to the Tai Chi app and completes their onboarding questionnaire,
the system automatically generates a **personalized 30-day workout plan** tailored
specifically to that user.

No two users get the same plan. A 55-year-old with back pain wanting to lose weight
will get a very different schedule than a 28-year-old beginner wanting stress relief.

---

## 🔄 How It Works — Step by Step

### Step 1: User Completes Onboarding

During signup, we collect a rich profile from the user:

| What We Ask | Why It Matters |
|---|---|
| Main Goals (e.g. Weight Loss, Better Balance) | Used to match workouts |
| Bothering Issues (e.g. Back Pain, Joint Pain) | Avoids unsafe exercises |
| Tai Chi Familiarity (Beginner/Intermediate/Advanced) | Sets intensity level |
| Training Frequency (Daily/Weekly/Rarely) | Adjusts intensity level |
| Preferred Workout Duration (10 / 20 / 30 mins) | Matches workout length |
| Special Occasions (e.g. Upcoming wedding) | Boosts event-prep workouts |
| Weight, Height, Target Weight, Age | Used for health analytics |

---

### Step 2: Signup Completes → Plan Generated Automatically

The moment the user hits **"Complete Signup"**:

1. A user account is created in the database
2. A login token is returned to the app immediately
3. In the **background**, the system silently runs:
   ```
   php artisan plan:generate {user_id}
   ```
   This is asynchronous — the user does not wait for it.

---

### Step 3: The Engine Scores Every Workout

The `WorkoutRecommendationEngine` goes through all workouts in the database
and gives each one a **score out of 100** based on how well it matches the user.

#### Scoring Formula

```
Score = GoalMatch + DifficultyMatch + HealthMatch + DurationMatch + SpecialOccasion
```

| Signal | Max Points | How It Works |
|---|---|---|
| **Goal Match** | 40 pts | +10 for each user goal that matches a workout tag |
| **Difficulty Match** | 25 pts | Beginner → Low intensity workouts score highest |
| **Health Match** | 20 pts | +10 if user has "Back Pain" AND workout is tagged "Back Pain Safe" |
| **Duration Match** | 10 pts | +10 if workout length is within 2 minutes of user's preferred duration |
| **Special Occasion** | 5 pts | +5 if user has an upcoming event AND workout has "Event Prep" tag |

---

### Step 4: The 30 Days Are Assigned

The 30 days are split into 3 **phases** of 10 days each:

```
Phase 1 — Foundation (Days 1–10)
  Purpose: Build habit, easy/gentle workouts
  Rest days: Day 3 and Day 7

Phase 2 — Building (Days 11–20)
  Purpose: Step up intensity, more variety
  Rest day: Day 14

Phase 3 — Flow (Days 21–30)
  Purpose: Full rewarding sequences, feel the progress
  Rest day: Day 28
```

For each phase, the engine:
1. Gets all workouts tagged to that phase
2. Sorts them by score (highest first)
3. Fills the 10 active days with the best-matched workouts
4. **If there aren't enough workouts, workouts repeat** (same workout, different daily focus note)
5. Rest days show a static "Take a break today" message

Each active day gets a **rotating daily focus note** like:
- *"Focus on your breathing rhythm today."*
- *"Pay attention to your posture and alignment."*
- *"Move slowly and feel each transition."*

---

### Step 5: User Accesses Their Plan in the App

The app calls the plan APIs to display the schedule:

| What the App Shows | API Endpoint |
|---|---|
| 30-day calendar grid | `POST /api/v2/my-plan/overview` |
| Full workout detail for a day | `POST /api/v2/my-plan/day` |
| Tap "Complete" on a workout | `POST /api/v2/my-plan/complete` |
| Progress screen (streak, calories) | `POST /api/v2/my-plan/progress` |
| Regenerate plan from Day 1 | `POST /api/v2/my-plan/regenerate` |

> **Access Control:** Only users with an **active subscription** OR an **active free trial**
> can access their plan. Other users see: *"Please subscribe to unlock your program."*

---

## 🏷️ The Tagging System — What Admins Must Do

**The entire personalization depends on admins correctly tagging each workout.**
A workout with no tags and no phase will never appear in any user's plan.

### In the Admin Panel: Workout Create/Edit

Admins fill in the following fields in the **sidebar** of the workout form:

---

#### 1. Progression Phase *(required for plan inclusion)*

| Phase | Days | Purpose |
|---|---|---|
| Phase 1: Foundation | Days 1–10 | Easiest, builds the habit |
| Phase 2: Building | Days 11–20 | Moderate step-up |
| Phase 3: Flow | Days 21–30 | Full, rewarding sequences |

---

#### 2. Intensity Level

| Level | For Whom |
|---|---|
| Low | Beginners, joint issues, high BMI, elderly users |
| Moderate | Intermediate users, some exercise experience |
| High | Advanced users, regular exercisers |

---

#### 3. Goal Tags *(check all that apply)*

| Tag | When to Use |
|---|---|
| Weight Loss | Burns fat / increases metabolism |
| Weight Gain / Strength | Builds muscle, strengthens body |
| Improve Balance | Stance, equilibrium, coordination |
| Stress Relief | Calming, meditative sequences |
| Flexibility & Mobility | Stretching, range of motion |
| Improve Energy | Energizing, wakes the body up |
| Better Sleep | Relaxation-focused, wind-down |
| Event Preparation | Toning quickly for a special occasion |

---

#### 4. Health Condition Tags *(check if workout is SAFE for these)*

| Tag | Meaning |
|---|---|
| Back Pain Safe | Low-impact, no spine-stressing bends |
| Joint Pain Safe | Gentle on knees, hips, wrists |
| High Blood Pressure | No intense cardio bursts |
| Chronic Fatigue Safe | Short duration, minimal exertion |
| Anxiety Safe | Calming, slow, meditative pace |

---

#### 5. Focus Area Tags *(optional, informational)*

Core & Posture / Lower Body / Upper Body / Breathing / Mindfulness / Full Body Flow

---

## 📊 Real-World Examples

### Sarah — 55 years old, Overweight, Back Pain, Wants Weight Loss

**Her profile:** Beginner, rarely exercises, prefers 10-min sessions, back pain

| Day | Workout Assigned | Why This Workout? |
|---|---|---|
| Day 1 | Gentle Qi Gong Standing Flow | Phase 1, Low, tagged: Weight Loss + Back Pain Safe |
| Day 3 | 🛌 Rest Day | Built-in rest |
| Day 11 | Slow Full-Body Tai Chi Sequence | Phase 2, Low, Back Pain Safe, Weight Loss |
| Day 21 | Moving Meditation Flow | Phase 3, scored highest: Weight Loss + Back Pain |

---

### James — 30 years old, Intermediate, Stress Relief

**His profile:** Intermediate Tai Chi, exercises weekly, prefers 20-min sessions

| Day | Workout Assigned | Why This Workout? |
|---|---|---|
| Day 1 | Breathing & Flow Foundation | Phase 1, Moderate, Stress Relief |
| Day 11 | Dynamic Balance Series | Phase 2, Moderate, Stress Relief + Balance |
| Day 21 | Advanced 8-Step Tai Chi Form | Phase 3, High, Stress Relief + Full Body |

---

## 🔧 How to Regenerate a User's Plan

If a user changes their goals, or an admin wants to reset someone's plan:

**User-triggered (via app):**
```
POST /api/v2/my-plan/regenerate
Body: { "access_token": "..." }
```

**Admin/Developer (via terminal):**
```bash
php artisan plan:generate {user_id}
```

Both actions **wipe the old 30 days** and rebuild fresh from Day 1 using the user's current profile.

---

## 📁 Key Files Reference

| File | What It Does |
|---|---|
| `app/Services/WorkoutRecommendationEngine.php` | The brain — scores workouts and builds the schedule |
| `app/Console/Commands/GenerateUserPlan.php` | Artisan command that triggers the engine |
| `app/Http/Controllers/api/v2/PlanController.php` | All 5 plan API endpoints |
| `app/Models/WorkoutTag.php` | Tag data model |
| `app/Models/UserDailyPlan.php` | One row per day per user (30 rows) |
| `database/seeders/WorkoutTagSeeder.php` | Seeds the 19 default tags (run once) |

---

## ⚠️ Important Notes for the Team

> **Every workout used in plans MUST have a Phase set.**
> Workouts without a Phase are ignored by the engine, regardless of tags.

> **Aim for at least 5 workouts per phase (15 total minimum).**
> With fewer, the engine repeats workouts. With 8–10 per phase, the plan feels fresh.

> **Plan generation is asynchronous.**
> When a user first opens the app right after signup, their plan might still be building.
> The overview API returns a special `status: "2"` code when this happens.
> The app should show: *"Your personalized plan is being prepared..."*

---

## 🔮 Planned Future Features

- [ ] Weekly check-in push notification (Day 7, 14, 21, 28)
- [ ] Admin panel to view a specific user's generated plan
- [ ] Streak badges (7-day 🔥, 14-day 💪, 30-day 🏆)
- [ ] "Skip Day" feature (marks day as skipped, doesn't break streak)
- [ ] Focus area scoring (tags exist, not yet used in the algorithm)
