@extends('dashboard.layout.main')



@section('body')
            <div class="profile-wrapper mb-30">
              <div class="profile-cover">
                <img src="{{asset('dash')}}/images/profile/profile-cover.jpg" alt="cover-image" />
                <div class="update-image">
                  <input type="file" />
                  <label for=""><i class="lni lni-camera"></i> Edit Cover Photo
                  </label>
                </div>
              </div>
              <div class="d-md-flex">
                <div class="profile-photo">
                  <div class="image">
                    <img src="{{ asset('storage/images/teachers/' . Auth::guard('tech')->user()->img) }}" alt="profile" />
                    <div class="update-image">
                      <input type="file" />
                      <label for=""><i class="lni lni-camera"></i></label>
                    </div>
                  </div>
                  <div class="profile-meta pt-25">
                    <h5 class="text-bold mb-10">{{ Auth::guard('tech')->user()->name }}</h5>
                    <p class="text-sm">{{ Auth::guard('tech')->user()->email }}</p>
                  </div>
                </div>
                <div class="profiles-activities w-100 pt-30">
                  <ul class="d-flex align-items-center">
                    <li class="mr-30">
                      <p><strong>234</strong> Posts</p>
                    </li>
                    <li class="mr-30">
                      <p><strong>34K</strong> Followers</p>
                    </li>
                    <li class="mr-30">
                      <p><strong>4K</strong> Following</p>
                    </li>
                    <li class="ms-auto">
                      <div class="more-btn-wrapper">
                        <button class="more-btn dropdown-toggle" id="moreAction" data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="lni lni-more-alt"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="moreAction">
                          <li class="dropdown-item">
                            <a href="#0" class="text-gray">Add All</a>
                          </li>
                          <li class="dropdown-item">
                            <a href="#0" class="text-gray">Remove All</a>
                          </li>
                        </ul>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="profile-info">
                <h5 class="text-bold mb-15">About Me</h5>
                <p class="text-sm mb-30">
                  {{ Auth::guard('tech')->user()->bio }}
                  <a href="#0" class="text-medium text-dark">[Read More]</a>
                </p>

                <ul class="socials">
                  <li>
                    <a href="#0"><i class="lni lni-facebook-fill"></i></a>
                  </li>
                  <li>
                    <a href="#0"><i class="lni lni-twitter-fill"></i></a>
                  </li>
                  <li>
                    <a href="#0"><i class="lni lni-instagram-fill"></i></a>
                  </li>
                  <li>
                    <a href="#0"><i class="lni lni-behance-original"></i></a>
                  </li>
                </ul>
              </div>
            </div>
@endsection
